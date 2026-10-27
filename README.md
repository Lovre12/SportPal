# SportPal

A web app that helps people find someone to play with. Players create a profile with their
sports, age and town, browse other players, narrow the list with live filters, and send an
invitation with a date, time and place.

Built with PHP and MySQL, using no framework. The filtering, search and sorting all run over AJAX,
so the player list updates without a page reload.

## Features

- **Accounts:** registration with profile-picture upload (validated with `getimagesize`) and
  login with sessions. Passwords are stored with `password_hash` and checked with
  `password_verify`.
- **Player directory:** a card grid of every player, with photo, age, town and preferred sports.
- **Live filtering:** filter by sport and location, search by name, sort A–Z or Z–A. Each
  control calls its own endpoint in `Ajax_handlers/` and swaps the results in place.
- **Play invitations:** message a player with a proposed date, time and location, stored in a
  `messages` table.
- **Profile page:** view and manage your own details.

## Tech

| Layer | Used |
|---|---|
| Backend | PHP 8 (`declare(strict_types=1)`), PDO and mysqli |
| Database | MySQL / MariaDB |
| Frontend | HTML, CSS, Bootstrap, vanilla JavaScript, AJAX |
| Local dev | XAMPP |

## Project structure

```
MainPage.php        player directory: filters, search, sort
Profile.php         the signed-in user's profile
Login.php           sign-in (password_verify, session)
Register1.php       sign-up with profile picture upload
Ajax_handlers/      filter_users, filter_options, search_users, sort_users, send_message
partials/           shared header and footer
db_connection.php   PDO connection settings
sport (8).sql       database schema with sample data
```

## Running it locally

1. Install [XAMPP](https://www.apachefriends.org/) and start Apache and MySQL.
2. Clone this repo into `htdocs/`.
3. In phpMyAdmin, create a database called `sport` and import `sport (8).sql`.
4. If your MySQL user or password differ from the XAMPP defaults, edit `db_connection.php`.
5. Open `http://localhost/SportPal/StartPage.html`.

## Database

Two tables:

- `sportuser`: name, gender, email, hashed password, age, residence, preferred sports, profile picture
- `messages`: sender, recipient, proposed date, time and location, message text, timestamp

## Roadmap

- Move the remaining mysqli AJAX handlers onto the shared PDO connection, with prepared
  statements throughout
- Rank players by how well their sports, location and age match yours
- Inbox view for received invitations
- Deploy a public demo
