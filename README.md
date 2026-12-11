# Advanced Web Programming - Homework

## Exercises
- **TD3, Exercise 7 (AJAX use case):** `attendance.js`, `save_attendance.php`
- **TD4, Exercise 4 (login with sessions):** `login.php`, `check_login.php`
- **TD4, Exercise 5 (restricted professor page):** `professor_session.php`

## TD3, Exercise 7: proposed use case
**Save attendance without reloading the page.** The professor ticks "Present" and
"Participated", then clicks "Save attendance". jQuery sends the table to the server
and shows a confirmation. The page does not reload, so the professor does not lose
their place, and a failed save is reported while the ticks are still on screen.

## How to run
1. Copy this folder to `C:\xampp\htdocs\attendance` (or `C:\wamp64\www\attendance`).
2. Start Apache and MySQL.
3. Open http://localhost/attendance/init.php once.
4. Open http://localhost/attendance/login.php

Test accounts (password `test1234`): `prof1`, `student1`, `admin1`.

## Group members
| Student | Part |
|---|---|
| CHOUDER ACHREF ABDELDJALIL | Login form and style |
| CHOUDER ACHREF ABDELDJALIL | Authentication, role pages, logout |
| CHOUDER ACHREF ABDELDJALIL | Professor page access control |
| CHOUDER ACHREF ABDELDJALIL | AJAX with jQuery |
| CHOUDER ACHREF ABDELDJALIL | Database and save script |
