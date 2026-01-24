# 🧠 Testify – Smart Online Examination Portal

Testify is a web-based **online examination portal** designed to automate and simplify the process of conducting exams. The system enables administrators to create and manage quizzes, while students can securely attempt exams and view results instantly. It is built to reduce manual effort, improve accuracy, and ensure a smooth online assessment experience.

---

## ✨ Key Features

- 👤 Secure user authentication for students and administrators  
- 📝 Subject-wise online examinations  
- ⚙️ Automated question paper generation  
- 📊 Instant evaluation and result display  
- 📈 Score tracking and performance monitoring  
- 🖥️ Simple, responsive, and user-friendly interface  

---

## 🛠️ Technology Stack

- **Frontend:** HTML, CSS, JavaScript  
- **Backend:** PHP  
- **Database:** MySQL  
- **Server:** Apache (XAMPP)

---

## ⚙️ Setup & Installation

1. Download or clone the repository.
2. Copy the project folder into:
3. Open **phpMyAdmin** and create a new database (e.g., `testify`).
4. Import the provided SQL file into the database.
5. Update database credentials in `dbConnection.php` if required:
```php
$conn = mysqli_connect("localhost", "root", "", "testify");

---

🎯 Use Case

Testify helps institutions and educators to:

Conduct online exams efficiently

Eliminate manual evaluation errors

Provide instant feedback and results to students

Manage examinations in a structured and scalable way

🚀 Future Enhancements

Role-based access control (Admin / Student)

Timer-based examinations

Question randomization for enhanced security

Analytics dashboard for exam performance insights

Integration with email or SMS notifications

👨‍💻 Author

Ayush Pawar
Computer Science Engineering Student

📌 Note

This project is developed for academic and learning purposes, demonstrating web development and database-driven application design.
