#  VibeShare – Positive Experience Submission System

VibeShare is a simple full-stack web application that allows users to share their positive daily experiences.
The project is built using **HTML, CSS, PHP, and MySQL**, and stores user submissions in a database.

---

##  Features

*  User-friendly form interface
*  Collects user details (Name, Email, Experience, etc.)
*  Rating system (1–10 scale)
*  Dropdown, radio buttons, and checkboxes
*  Stores data in MySQL database
*  Success message after submission
*  Clean and centered UI design

---

##  Technologies Used

* HTML5
* CSS3
* PHP (Core PHP)
* MySQL (Database)

---

##  Project Structure

```id="php1"
project-folder/
│
├── form.php
├── submit.php
├── style_forum_1.css
│
├── output
    ├── submit_form_result.png
    ├── form.png
```

---

##  Output Preview

The UI output of the project is available in:

```id="php2"
form.png
```

---

##  Setup Instructions

###  Setup Server

* Install XAMPP / WAMP / MAMP
* Start **Apache** and **MySQL**

---

###  Create Database

Open phpMyAdmin and run:

```sql id="php3"
CREATE DATABASE good_vibes_form;

USE good_vibes_form;

CREATE TABLE form (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    scale INT,
    place VARCHAR(50),
    time_of_day VARCHAR(50),
    emotions TEXT,
    experience TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

###   Run the Project

* Place project folder inside `htdocs` (XAMPP)
* Open browser and go to:

```id="php4"
http://localhost/projects/form/forum.php
```

---

##  Learning Concepts Covered

* HTML Forms (input, select, textarea)
* Handling POST data in PHP
* Working with arrays (checkbox values)
* MySQL database connection
* SQL INSERT queries
* Basic backend validation
* Client-server interaction

---

##  Important Note

Current version is for **learning purposes only**.
For production, I should:

* Use prepared statements (to prevent SQL Injection)
* Validate and sanitize inputs
* Add form validation (frontend + backend)

---

##  Future Improvements

* Add form validation (JavaScript + PHP)
* Show submitted data in a dashboard
* Add login system
* Improve UI responsiveness
* Store data securely using prepared statements

---

##  Author

Created by **Hafsa Tahir(Software Engineering student)**
