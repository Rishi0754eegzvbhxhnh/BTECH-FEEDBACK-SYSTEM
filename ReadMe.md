
# 📊 BTECH-Feedback System

A web-based feedback system built using **PHP** and **MySQL** for B.Tech colleges.  
This system allows students to provide structured feedback about faculty members, and administrators can analyze the results to improve teaching quality.

---

## 🚀 Features
- Student login and authentication
- Faculty feedback submission form
- Feedback categories (e.g., subject knowledge, communication, punctuality)
- Admin dashboard to view and analyze feedback
- Secure storage of responses in MySQL database
- Simple, modular PHP codebase for easy customization

---

## 🛠️ Tech Stack
- **Frontend:** HTML, CSS, JavaScript (Bootstrap for styling)
- **Backend:** PHP (Core PHP, procedural or modular approach)
- **Database:** MySQL
- **Server:** Apache (XAMPP/WAMP/LAMP)

---

## 📂 Project Structure
```
faculty-feedback-system/
│── index.php              # Student login page
│── feedback.php           # Feedback form
│── submit_feedback.php    # Handles form submission
│── admin/
│   ├── dashboard.php      # Admin dashboard
│   ├── view_feedback.php  # View feedback reports
│── config/
│   └── db.php             # Database connection file
│── assets/
│   ├── css/               # Stylesheets
│   ├── js/                # JavaScript files
│   └── images/            # Logos, icons
│── README.md              # Project documentation
```

---

## ⚙️ Installation & Setup
1. Clone the repository:
   ```bash
   git clone https://github.com/KumarRishi/Btech-feedback-system.git
   ```
2. Move the project folder into your server directory:
   - For XAMPP: `htdocs/`
   - For WAMP: `www/`
3. Import the database:
   - Open **phpMyAdmin**
   - Create a new database (e.g., `feedback_system`)
   - Import `feedback_system.sql` (provided in the project)
4. Update database credentials in `config/db.php`:
   ```php
   $host = "localhost";
   $user = "root";
   $password = "";
   $dbname = "feedback_system";
   ```
5. Start Apache and MySQL from XAMPP/WAMP.
6. Open the project in browser:
   ```
   http://localhost/faculty-feedback-system
   ```

---

## 🔑 Default Credentials
- **Admin Login**
  - Username: `admin`
  - Password: `admin123`

*(You can update these in the database.)*

---

## 📊 Future Enhancements
- Role-based access (Faculty, Student, Admin)
- Graphical reports using Chart.js
- Export feedback data to Excel/PDF
- Email notifications for feedback submission

---

## 🤝 Contributing
Contributions are welcome!  
1. Fork the repository  
2. Create a new branch (`feature-xyz`)  
3. Commit your changes  
4. Push to your branch  
5. Open a Pull Request  

---


---

## 👨‍💻 Author
Developed by **RishiKumar Maidam**  
B.Tech in Data Science, TKR College of Engineering and Technology  
```

---

