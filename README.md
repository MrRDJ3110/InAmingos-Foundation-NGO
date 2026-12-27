# InAmingos-Foundation-NGO

## Notes Share for Students

A simple, responsive notes-sharing web app for students, built with
**HTML, CSS, JavaScript, PHP and MySQL** — designed to run on **XAMPP**.

### Features

1. Students register with a name, a unique **Login ID** and a password, then log in.
2. Upload notes (**PDF, DOCX, JPG/PNG**, max **5 MB**) with a title and subject.
3. Share a note by entering another student's Login ID — an error is shown if the ID does not exist.
4. **My Notes** — the owner can view, download, share, unshare and delete their notes.
5. **Shared With Me** — shows the note, subject, sender's Login ID and date.
6. Logout.

### Security

- Passwords are hashed with `password_hash()` / verified with `password_verify()`.
- All database queries use **prepared statements** (PDO).
- Uploads are validated by extension **and** MIME type; files are stored with random names.
- Only the owner and explicitly shared students can open a file — including by
  typing the direct link (checked in `notes-share/download.php`).

### Folder Structure

```
notes-share/
├── index.php            → landing page (redirects based on login state)
├── register.php         → student sign-up
├── login.php            → sign in
├── logout.php           → sign out
├── dashboard.php        → My Notes (list, share, unshare, delete)
├── upload.php           → upload a note
├── view.php             → open a note (owner or shared)
├── download.php         → protected file download / inline preview
├── share.php            → share by login ID
├── unshare.php          → remove a share
├── delete.php           → confirm + delete
├── shared-with-me.php   → notes shared with me
├── config/db.php        → DB connection + session
├── includes/functions.php → helpers (auth, flash, access checks)
├── includes/header.php  / footer.php
├── css/style.css
├── uploads/             → uploaded files (random names, git-ignored)
└── database/notes_share.sql → creates the users, notes, shares tables
```

### Setup (XAMPP)

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy the `notes-share` folder into `C:\xampp\htdocs\`.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) → **Import** →
   upload `notes-share/database/notes_share.sql` (or run it in the SQL tab).
4. Visit `http://localhost/notes-share/`, register two student accounts,
   then upload, share and download notes.

> Database settings (host/user/password) are in
> `notes-share/config/db.php` — XAMPP defaults: `localhost` / `root` / empty password.
