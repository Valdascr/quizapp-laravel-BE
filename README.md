# 🧠 Quiz App Backend (Laravel API)

This is the **backend API** for the **Quiz App**, built with **Laravel**.  
It powers the quiz platform that allows users to register, log in, take quizzes, and view their results and statistics.

---

## 🚀 Tech Stack

- **Laravel 11**
- **MySQL**
- **Laravel Sanctum** (for API authentication)
- **Eloquent ORM**
- **CORS** (for frontend communication)
- **Feature Tests (PHPUnit)** for API validation

---

## ⚙️ Setup & Installation

## 1️⃣ Clone the repository
```bash
git clone https://github.com/Valdascr/quiz-app-backend.git
cd quiz-app-backend
```

## 2️⃣ Install dependencies
```bash
composer install
```
## 3️⃣ Create the .env file
```bash
cp .env.example .env
```

## Edit your .env file and set your database credentials:
```json
APP_NAME=QuizApp
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quiz_app
DB_USERNAME=root
DB_PASSWORD=
```
## 4️⃣ Generate application key
```bash
php artisan key:generate
```

## 5️⃣ Run migrations and seed data
```bash
php artisan migrate --seed
```
## 6️⃣ Start the development server
```bash
php artisan serve
```

## Your API will be running at:
```json
http://localhost:8000/api
```
## 📁 Project Features
```json
✅ User registration & login
✅ JWT-style Bearer token authentication (Laravel Sanctum)
✅ Quiz categories and questions with multiple answers
✅ Saving and viewing quiz results
✅ User profile with personal statistics
✅ Protected routes for authenticated users
✅ Feature tests for key API endpoints
```
## 🧪 Testing
The project includes Feature tests, which are powered by PHPUnit.
```bash
php artisan test
```

## Optional: Testing environment configuration
Make sure .env.testing contains:

```json
APP_ENV=testing
DB_CONNECTION=sqlite
DB_DATABASE=:memory:
```

## 🧱 Project Structure
```
app/
 ├─ Http/
 │   ├─ Controllers/
 │   │   ├─ AuthController.php
 │   │   ├─ CategoryController.php
 │   │   ├─ ResultController.php
 │   │   └─ UserController.php
 ├─ Models/
 │   ├─ User.php
 │   ├─ Question.php
 │   ├─ Answer.php
 │   └─ Result.php
database/
 ├─ migrations/
 ├─ seeders/
 └─ factories/
tests/
 ├─ Feature/
 └─ Unit/
```
## 🔗 Related Repository
Frontend (React):
https://github.com/Valdascr/quizapp-FE

## 📄 License

This project is open-source software licensed under the MIT License.

## 👨‍💻 Author
Valdas Cirtautas 
https://github.com/Valdascr

## ✅ Summary

This backend provides a complete Laravel API for the Quiz App, including:

secure authentication,

structured endpoints for quizzes and results,

and feature-level PHPUnit tests.

Use it together with the Quiz App Frontend https://github.com/Valdascr/quizapp-FE
 for the full experience 🎯

