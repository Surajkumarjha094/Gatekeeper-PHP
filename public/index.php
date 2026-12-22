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
<title>Gatekeeper | API Management</title>

<style>
*{box-sizing:border-box;margin:0;padding:0}

body{
    font-family:Inter,Arial,sans-serif;
    background:#0b1120;
    color:#e2e8f0;
    min-height:100vh;
}

header{
    height:76px;
    padding:0 7%;
    display:flex;
    align-items:center;
    justify-content:space-between;
    border-bottom:1px solid #1e293b;
    background:#101827;
}

.logo{font-size:23px;font-weight:800;color:#fff}
.logo span{color:#38bdf8}
.tag{color:#94a3b8;font-size:13px}

.container{max-width:1100px;margin:45px auto;padding:0 22px}
.hero{margin-bottom:30px}
.hero small{color:#38bdf8;letter-spacing:2px;font-weight:700}
.hero h1{font-size:32px;margin:12px 0}
.hero p{color:#94a3b8;line-height:1.6}

.card{
    background:#111c2e;
    border:1px solid #24344c;
    border-radius:14px;
    padding:25px;
    margin-bottom:22px;
}

.card h2{font-size:19px;margin-bottom:18px;color:#f8fafc}

.grid{display:grid;grid-template-columns:1fr 1fr;gap:22px}

input{
    width:100%;
    padding:14px;
    margin:7px 0 15px;
    background:#0b1424;
    border:1px solid #334155;
    border-radius:8px;
    color:white;
    outline:none;
}

input:focus{border-color:#38bdf8}

button{
    padding:12px 18px;
    background:#0284c7;
    color:white;
    border:0;
    border-radius:8px;
    font-weight:700;
    cursor:pointer;
    transition:.2s;
}

button:hover{background:#0369a1}
button:disabled{opacity:.6;cursor:not-allowed}

.danger{background:#dc2626}
.danger:hover{background:#b91c1c}

.key{
    padding:17px;
    margin-top:13px;
    background:#0b1424;
    border:1px solid #26364d;
    border-radius:10px;
    overflow-wrap:anywhere;
}

.key p{color:#94a3b8;margin:10px 0}
.active{color:#4ade80!important}
.revoked{color:#f87171!important}

#message{
    display:none;
    padding:12px 15px;
    margin-bottom:20px;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
}

#message.success{
    display:block;
    color:#4ade80;
    background:#102f25;
    border:1px solid #166534;
}

#message.error{
    display:block;
    color:#f87171;
    background:#351b22;
    border:1px solid #991b1b;
}

.generated-key{
    margin-top:15px;
    margin-bottom:20px;
    padding:18px;
    background:#102f25;
    border:1px solid #166534;
    border-radius:10px;
}

.generated-key strong{
    color:#4ade80;
}

.generated-key code{
    display:block;
    margin:12px 0;
    padding:13px;
    background:#0b1424;
    color:#4ade80;
    overflow-wrap:anywhere;
    border-radius:6px;
    user-select:all;
    line-height:1.6;
}

.generated-key p{
    color:#94a3b8;
    font-size:12px;
    margin-bottom:12px;
}

.hidden{display:none!important}

.welcome{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
}

footer{text-align:center;padding:25px;color:#64748b;font-size:13px}

@media(max-width:700px){
    .grid{grid-template-columns:1fr}
    .welcome{align-items:flex-start;flex-direction:column}
    .hero h1{font-size:26px}
    header{padding:0 20px}
}
</style>
</head>

<body>

<header>
    <div class="logo">Gatekeeper<span>.</span></div>
    <div class="tag">API MANAGEMENT PLATFORM</div>
</header>

<main class="container">

    <section class="hero">
        <small>DEVELOPER CONTROL CENTER</small>
        <h1>Manage your APIs. Secure your access.</h1>
        <p>Generate, monitor and manage your API keys from one simple dashboard.</p>
    </section>

    <p id="message" role="status" aria-live="polite"></p>

    <div id="generatedKeyContainer"></div>

    <section id="authSection"
        class="<?php echo $isLoggedIn ? 'hidden' : ''; ?>">

        <div class="grid">

            <div class="card">
                <h2>Create your account</h2>

                <form id="registerForm">
                    <input name="name" placeholder="Full Name" required>
                    <input name="email" type="email" placeholder="Email Address" required>
                    <input name="password" type="password"
                        placeholder="Password (minimum 6 characters)"
                        required minlength="6">

                    <button type="submit">Create Account →</button>
                </form>
            </div>

            <div class="card">
                <h2>Welcome back</h2>

                <form id="loginForm">
                    <input name="email" type="email" placeholder="Email Address" required>
                    <input name="password" type="password" placeholder="Password" required>

                    <button type="submit">Login to Dashboard →</button>
                </form>
            </div>

        </div>
    </section>

    <section id="dashboard"
        class="<?php echo $isLoggedIn ? '' : 'hidden'; ?>">

        <div class="card welcome">

            <div>
                <p class="tag">YOUR WORKSPACE</p>

                <h2 style="margin:8px 0">
                    Welcome, <?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?>!
                </h2>

                <p class="tag">Manage your API credentials securely.</p>
            </div>

            <button class="danger" onclick="logout()">Logout</button>
        </div>

        <div class="grid">

            <div class="card">
                <h2>＋ Generate API Key</h2>

                <p class="tag">Create a new credential for your application.</p>

                <form id="keyForm" style="margin-top:18px">
                    <input name="api_name" placeholder="e.g. Payment API" required>
                    <button type="submit">Generate API Key</button>
                </form>
            </div>

            <div class="card">
                <h2>API Security</h2>

                <p class="tag">Your API keys can be managed from this dashboard.</p>

                <p style="margin-top:18px;color:#4ade80">
                    ● Session authenticated
                </p>

                <p class="tag" style="margin-top:8px">
                    Revoke keys that you no longer need.
                </p>
            </div>

        </div>

        <div class="card">
            <h2>My API Keys</h2>

            <p class="tag">View and manage your generated API credentials.</p>

            <div id="keysList" style="margin-top:15px">Loading...</div>
        </div>

    </section>

</main>

<footer>
    © 2026 Gatekeeper API Management Platform · Built with PHP & MySQL
</footer>

<script>

const message = document.getElementById("message");

function showMessage(text, type = "success") {
    message.textContent = text;
    message.className = type;
}

async function sendRequest(url, method, data = null) {

    const options = {
        method,
        credentials: "same-origin"
    };

    if (data !== null) {
        options.headers = {"Content-Type":"application/json"};
        options.body = JSON.stringify(data);
    }

    const response = await fetch(url, options);
    const raw = await response.text();

    let result;

    try {
        result = JSON.parse(raw);
    } catch (error) {
        console.error("Invalid server response:", raw);
        throw new Error("Server returned an invalid response. Check server logs.");
    }

    if (!response.ok) {
        throw new Error(result.message || "Request failed");
    }

    return result;
}

// REGISTER

document.getElementById("registerForm").addEventListener("submit", async function(e) {

    e.preventDefault();

    const data = Object.fromEntries(new FormData(this));

    try {

        const result = await sendRequest("api/register.php", "POST", data);

        showMessage(result.message + ". Please login.", "success");

        this.reset();

    } catch(error) {

        showMessage(error.message, "error");

    }

});

// LOGIN

document.getElementById("loginForm").addEventListener("submit", async function(e) {

    e.preventDefault();

    const data = Object.fromEntries(new FormData(this));

    try {

        const result = await sendRequest("api/login.php", "POST", data);

        showMessage(result.message, "success");

        location.reload();

    } catch(error) {

        showMessage(error.message, "error");

    }

});

// LOAD API KEYS

async function loadKeys() {

    try {

        const keys = await sendRequest("api/keys.php", "GET");

        const list = document.getElementById("keysList");

        list.innerHTML = "";

        if (!Array.isArray(keys)) {
            throw new Error("Invalid API key list received.");
        }

        if (!keys.length) {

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
            status.className = key.status === "active" ? "active" : "revoked";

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

    } catch(error) {

        showMessage(error.message, "error");

    }

}

// GENERATE API KEY

document.getElementById("keyForm").addEventListener("submit", async function(e) {

    e.preventDefault();

    const form = this;
    const submitButton = form.querySelector("button[type='submit']");
    const data = Object.fromEntries(new FormData(form));

    submitButton.disabled = true;
    submitButton.textContent = "Generating...";

    try {

        const result = await sendRequest("api/keys.php", "POST", data);

        if (!result.api_key) {
            throw new Error("API key was created, but the server did not return its value.");
        }

        showMessage("✓ API key generated successfully!", "success");

        // Display the newly generated key

        const container = document.getElementById("generatedKeyContainer");
        container.innerHTML = "";

        const keyBox = document.createElement("div");
        keyBox.className = "generated-key";

        const heading = document.createElement("strong");
        heading.textContent = "Your New API Key";

        const keyText = document.createElement("code");
        keyText.textContent = result.api_key;

        const note = document.createElement("p");
        note.textContent = "Copy and store this key securely. Do not share it publicly.";

        const copyButton = document.createElement("button");
        copyButton.textContent = "Copy API Key";

        copyButton.addEventListener("click", async function() {

            try {

                await navigator.clipboard.writeText(result.api_key);

                copyButton.textContent = "Copied!";

            } catch(error) {

                showMessage("Copy failed. Please select and copy the key manually.", "error");

            }

        });

        keyBox.append(heading, keyText, note, copyButton);
        container.appendChild(keyBox);

        form.reset();

        await loadKeys();

    } catch(error) {

        showMessage(error.message, "error");

    } finally {

        submitButton.disabled = false;
        submitButton.textContent = "Generate API Key";

    }

});

// REVOKE API KEY

async function revokeKey(id) {

    try {

        const result = await sendRequest(
            "api/keys.php?id=" + encodeURIComponent(id),
            "DELETE"
        );

        showMessage(result.message, "success");

        await loadKeys();

    } catch(error) {

        showMessage(error.message, "error");

    }

}

// LOGOUT

async function logout() {

    try {

        const result = await sendRequest("api/logout.php", "POST");

        showMessage(result.message, "success");

        location.reload();

    } catch(error) {

        showMessage(error.message, "error");

    }

}

<?php if ($isLoggedIn): ?>
loadKeys();
<?php endif; ?>

</script>

</body>
</html>
