# 🔐 Gatekeeper-PHP – API Management Platform

A PHP-based API Management Platform that allows users to register, generate API keys, manage their API credentials, revoke keys, and verify API requests securely.

Built using **Core PHP, MySQL, PDO, REST APIs, HTML, CSS, and JavaScript**.

## 🚀 Project Overview

Gatekeeper-PHP is a web-based API key management system designed to simplify API credential management.

Users can create an account, log in, generate unique API keys, view their existing keys, and revoke keys whenever required.

The platform also provides a REST API endpoint to verify API keys using Bearer Token authentication.

## ✨ Features

- **User Registration:** Create an account with securely hashed passwords.
- **User Authentication:** Login and logout using PHP sessions.
- **API Key Generation:** Generate unique API keys using PHP's secure random number generation.
- **API Key Management:** View API keys associated with the logged-in user.
- **Revoke API Keys:** Revoke API keys that are no longer needed.
- **API Key Verification:** Verify API keys through a REST API endpoint.
- **Bearer Token Authentication:** Authenticate API requests using the Authorization header.
- **Database Integration:** Store and manage user accounts and API keys using MySQL.
- **PDO & Prepared Statements:** Use prepared statements for database operations.

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| PHP (Core PHP) | Backend development |
| MySQL | Database management |
| PDO | Database connectivity |
| HTML5 | Web page structure |
| CSS3 | User interface styling |
| JavaScript | Frontend interactions |
| Fetch API | Communication with backend APIs |
| REST API | API key verification |
| XAMPP | Local development environment |
| Git & GitHub | Version control |

## 📂 Project Structure

```text
Gatekeeper-PHP/
│
├── api/
│   ├── keys.php
│   ├── login.php
│   ├── logout.php
│   ├── register.php
│   └── verify.php
│
├── config/
│   └── database.php
│
├── database/
│   └── schema.sql
│
├── models/
│   ├── ApiKey.php
│   └── user.php
│
├── public/
│   ├── api/
│   │   ├── keys.php
│   │   ├── login.php
│   │   ├── logout.php
│   │   ├── register.php
│   │   └── verify.php
│   │
│   ├── css/
│   └── index.php
│
├── .gitignore
└── README.md
```

## ⚙️ Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/Surajkumarjha094/Gatekeeper-PHP.git
```

### 2. Move into the Project Directory

```bash
cd Gatekeeper-PHP
```

### 3. Set Up the Database

1. Start Apache and MySQL using XAMPP.
2. Open phpMyAdmin.
3. Create a database named `gatekeeper_php`.
4. Import the `database/schema.sql` file.

### 4. Configure Database Connection

Open:

```text
config/database.php
```

The project supports environment variables for database configuration.

For local XAMPP development, the default configuration is:

```text
DB_HOST=127.0.0.1
DB_PORT=3307
DB_NAME=gatekeeper_php
DB_USER=root
DB_PASSWORD=
```

Update these values according to your local MySQL configuration.

For deployment, configure the database environment variables through your hosting provider.

### 5. Start the PHP Development Server

Run this command from the project root:

```bash
php -S localhost:8000 -t public
```

### 6. Open the Application

Visit:

```text
http://localhost:8000
```

## 🔗 API Endpoints

The following endpoints are available through the `public/api/` directory.

| Endpoint | Method | Description |
|---|---|---|
| `/api/register.php` | POST | Register a new user |
| `/api/login.php` | POST | Authenticate a user |
| `/api/logout.php` | POST | Logout the user |
| `/api/keys.php` | GET | Retrieve API keys |
| `/api/keys.php` | POST | Generate an API key |
| `/api/keys.php` | DELETE | Revoke an API key |
| `/api/verify.php` | GET | Verify an API key |

## 🔑 API Key Verification

Gatekeeper-PHP supports Bearer Token authentication for API key verification.

### Example Request

```http
GET /api/verify.php HTTP/1.1
Host: localhost:8000
Authorization: Bearer YOUR_API_KEY
```

### Successful Response

HTTP Status: `200 OK`

```json
{
  "success": true,
  "message": "Valid API Key",
  "api_name": "Weather API"
}
```

### Invalid or Revoked API Key

HTTP Status: `401 Unauthorized`

```json
{
  "success": false,
  "message": "Invalid or revoked API Key"
}
```

## 🔒 Security Implementation

- Password hashing using PHP `password_hash()`.
- Password verification using `password_verify()`.
- Secure API key generation using `random_bytes()`.
- Database queries using PDO prepared statements.
- Session ID regeneration after successful login.
- Bearer Token authentication for API verification.
- Environment variables for deployment database configuration.

**Note:** This project is an educational MVP. API keys are currently stored in plaintext in the database. Production use would require hashed API key storage, stronger authorization protections, rate limiting, and additional security controls.

## 🎯 Learning Outcomes

Through this project, I gained practical experience in:

- Core PHP backend development.
- Object-Oriented Programming concepts.
- MySQL database integration using PDO.
- Building and consuming REST APIs.
- User authentication and session management.
- API key generation and validation.
- HTTP methods and status codes.
- Git and GitHub version control.
- Local development and deployment configuration.

## 🔮 Future Enhancements

- API usage analytics and request tracking.
- Rate limiting for API requests.
- API key expiration management.
- Secure hashed API key storage.
- Role-based access control.
- API usage dashboard.
- Actual third-party API gateway routing.

## 👨‍💻 Author

**Suraj Kumar Jha**

B.Tech – Computer Science and Engineering (Data Science)

GitHub: [@Surajkumarjha094](https://github.com/Surajkumarjha094)

---

⭐ If you find this project useful, consider giving it a star!