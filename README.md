# MySQL/PHP SQL Injection Lab

A small, intentionally vulnerable PHP + MySQL application built to practice and document different classes of SQL injection — from a basic vulnerable `SELECT` all the way to cracking the database's own root password.

`index.php` links to all five labs:

```
1. Lab 1: Vulnerable SELECT
2. Lab 2: Simple Authentication Bypass
3. Lab 3: Data exfiltration using SQLi in an UPDATE statement
4. Lab 4: Blind UPDATE statement injection in an unexpected place
5. Lab 5: Cracking MySQL/MariaDB Password
```

Each lab is a single PHP page talking to a `employee` table in a `ddii` database. The app is deliberately written the way a lot of real legacy PHP still is — user input concatenated straight into SQL strings — to make each injection class easy to isolate and demonstrate.

## Repository structure

```
.
├── index.php              # Landing page linking to all labs
├── lab1.php               # Lab 1 target application
├── lab1/
│   ├── lab1_results.md    # Lab 1 write-up
│   └── lab1_image/        # Supporting screenshots
├── lab2.php               # Lab 2 target application
├── lab3.php               # Lab 3 target application
├── lab3/
│   ├── README.md          # Lab 3 write-up
│   └── image*.png         # Supporting screenshots
├── lab4.php               # Lab 4 target application
├── lab4/
│   ├── README.md          # Lab 4 write-up
│   └── image*.png         # Supporting screenshots
├── lab5.php               # Lab 5 target application
└── lab5/
    ├── README.md          # Lab 5 write-up
    └── image*.png         # Supporting screenshots
```

## Labs

### [Lab 1 — Vulnerable SELECT](lab1/lab1_results.md)
The `search` field in `lab1.php` is concatenated into a `SELECT ... WHERE lname LIKE '%...%'` query with no sanitization. A classic UNION-based injection is used to fingerprint the DB user/version, enumerate `information_schema` for tables and columns, and dump the `employee` table — including password data.

### Lab 2 — Simple Authentication Bypass
`lab2.php` builds its login check as `SELECT * FROM employee WHERE email='...' and password='...'` directly from POSTed credentials, allowing the password (or both fields) check to be short-circuited with a classic `' OR '1'='1` style payload to log in without valid credentials.

### [Lab 3 — Data Exfiltration via an UPDATE Statement](lab3/README.md)
`lab3.php` updates the logged-in user's email address from unsanitized POST input, and reflects the new value back on the page. Because there's no `SELECT` output to read from directly, the database name and table name are extracted by encoding them as numbers (`hex()` / `conv()`) and smuggling them through the `email` field, then decoding them locally.

### [Lab 4 — Blind Injection via the `User-Agent` Header](lab4/README.md)
`lab4.php` writes the raw `User-Agent` HTTP header into an `UPDATE` statement, with no output reflected anywhere on the page — a fully blind injection point. The database name is recovered one character at a time using a time-based (`SLEEP()`) conditional payload, intercepted and modified with Burp Suite.

### [Lab 5 — Cracking the MySQL/MariaDB Root Password](lab5/README.md)
`lab5.php` runs its search query as the **root** MySQL user. A UNION-based injection is used to confirm the privileged DB user, pull the root account's password hash straight out of `mysql.user`, and crack it offline with John the Ripper against `rockyou.txt`.

## Disclaimer

This application is intentionally vulnerable and built for local, offline learning purposes only. Do not deploy it on a public-facing server, and do not use any technique shown here against systems you don't own or have explicit authorization to test.
