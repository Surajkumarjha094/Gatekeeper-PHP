
<?php
session_start();
$isLoggedIn = isset($_SESSION["user_id"]);
$userName = $_SESSION["user_name"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gatekeeper PHP Dashboard</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #172554;
            color: white;
            padding: 20px 8%;
            font-size: 22px;
            font-weight: bold;
        }

        .container {
            max-width: 850px;
            margin: 35px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 12px #00000012;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 15px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button {
            padding: 11px 18px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin: 5px 3px;
        }

        .danger { background: #dc2626; }

        .key {
            background: #f8fafc;
            padding: 15px;
            margin: 12px 0;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            overflow-wrap: anywhere;
        }

        #message { margin: 15px 0; }
        .hidden { display: none; }
    </style>
</head>

<body>

<header>Gatekeeper. PHP API Management</header>

<div class="container">

    <p id="message"></p>

    <section id="authSection"
        class="<?php echo $isLoggedIn ? 'hidden' : ''; ?>">

        <div class="card">
            <h2>User Registration</h2>

            <form id="registerForm">
                <input name="name" placeholder="Full Name" required>
                <input name="email" type="email" placeholder="Email" required>
                <input name="password" type="password"
                       placeholder="Password (minimum 6 characters)" required>

                <button type="submit">Register</button>
            </form>
        </div>

        <div class="card">
            <h2>User Login</h2>

            <form id="loginForm">
                <input name="email" type="email" placeholder="Email" required>
                <input name="password" type="password" placeholder="Password" required>

                <button type="submit">Login</button>
            </form>
        </div>

    </section>

    <section id="dashboard"
        class="<?php echo $isLoggedIn ? '' : 'hidden'; ?>">

        <div class="card">
            <h2>Welcome, <?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?>!</h2>
            <p>Manage your API keys from here.</p>
            <button onclick="logout()" class="danger">Logout</button>
        </div>

        <div class="card">
            <h2>Create API Key</h2>

            <form id="keyForm">
                <input name="api_name" placeholder="Enter API Name" required>
                <button type="submit">Generate API Key</button>
            </form>
        </div>

        <div class="card">
            <h2>My API Keys</h2>
            <div id="keysList">Loading...</div>
        </div>

    </section>

</div>

<script>
const message = document.getElementById("message");

function showMessage(text) {
    message.textContent = text;
}

async function sendRequest(url, method, data = null) {
    const options = { method };

    if (data !== null) {
        options.headers = { "Content-Type": "application/json" };
        options.body = JSON.stringify(data);
    }

    const response = await fetch(url, options);
    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.message || "Request failed");
    }

    return result;
}

document.getElementById("registerForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const data = Object.fromEntries(new FormData(this));

    try {
        const result = await sendRequest("api/register.php", "POST", data);
        showMessage(result.message + ". Please login.");
        this.reset();
    } catch (error) {
        showMessage(error.message);
    }
});

document.getElementById("loginForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const data = Object.fromEntries(new FormData(this));

    try {
        const result = await sendRequest("api/login.php", "POST", data);
        showMessage(result.message);
        location.reload();
    } catch (error) {
        showMessage(error.message);
    }
});

async function loadKeys() {
    try {
        const keys = await sendRequest("api/keys.php", "GET");

        const list = document.getElementById("keysList");
        list.innerHTML = "";

        if (keys.length === 0) {
            list.textContent = "No API keys created yet.";
            return;
        }

        keys.forEach(key => {
            const div = document.createElement("div");
            div.className = "key";

            const name = document.createElement("strong");
            name.textContent = key.api_name;

            const details = document.createElement("p");
            details.textContent = "Key: " + key.api_key;

            const status = document.createElement("p");
            status.textContent = "Status: " + key.status;

            div.append(name, details, status);

            if (key.status === "active") {
                const button = document.createElement("button");
                button.className = "danger";
                button.textContent = "Revoke";

                button.addEventListener("click", () => revokeKey(key.id));

                div.appendChild(button);
            }

            list.appendChild(div);
        });

    } catch (error) {
        showMessage(error.message);
    }
}

document.getElementById("keyForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const data = Object.fromEntries(new FormData(this));

    try {
        const result = await sendRequest("api/keys.php", "POST", data);
        showMessage(result.message);
        this.reset();
        loadKeys();
    } catch (error) {
        showMessage(error.message);
    }
});

async function revokeKey(id) {
    try {
        const result = await sendRequest("api/keys.php?id=" + id, "DELETE");
        showMessage(result.message);
        loadKeys();
    } catch (error) {
        showMessage(error.message);
    }
}

async function logout() {
    try {
        const result = await sendRequest("api/logout.php", "POST");
        showMessage(result.message);
        location.reload();
    } catch (error) {
        showMessage(error.message);
    }
}

<?php if ($isLoggedIn): ?>
loadKeys();
<?php endif; ?>
</script>

</body>
</html>
