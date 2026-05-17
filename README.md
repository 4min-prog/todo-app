# 📝 Todo App

A simple and clean **CRUD** application built with **PHP** and **MySQL**.

---

## 🚀 Features

- ✅ Add new tasks
- 📋 List all tasks
- ✏️ Update existing tasks
- 🗑️ Delete tasks

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Frontend | HTML, CSS |
| Backend | PHP |
| Database | MySQL |

---

## 📁 Project Structure

```
todo-app/
├── index.php        # Main page (task list + add form)
├── kayit.php        # Create - Add new task
├── listele.php      # Read - List tasks
├── g_form.php       # Update form
├── guncelle.php     # Update - Edit task
├── sil.php          # Delete - Remove task
├── db.example.php   # Database config example
├── style.css        # Stylesheet
└── todo_app.sql     # Database schema
```

---

## ⚙️ Installation

### 1. Clone the repository
```bash
git clone https://github.com/4min-prog/todo-app.git
cd todo-app
```

### 2. Setup the database
- Open **phpMyAdmin** or MySQL client
- Create a new database called `todo_app`
- Import `todo_app.sql`

```sql
CREATE DATABASE todo_app;
USE todo_app;
-- Then import todo_app.sql
```

### 3. Configure database connection
```bash
cp db.example.php db.php
```

Edit `db.php` with your credentials:
```php
$localhost = "localhost";
$root      = "your_username";
$pass      = "your_password";
$db        = "todo_app";
```

### 4. Run the project
- Move the project folder to `htdocs` (XAMPP) or `www` (WAMP)
- Start **Apache** and **MySQL** from your control panel
- Visit: `http://todoapp.ct.ws/`

---

## 📸 Preview

> *Add a screenshot here by uploading an image and linking it:*
> `![Preview](screenshot.png)`

---

## 👤 Author

**4MIN Web Studio**
🌐 [4min.netlify.app](https://4min.netlify.app)

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).
