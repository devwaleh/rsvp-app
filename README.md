🎉 Event RSVP SaaS — Open-Source Event Management (Laravel 12)

A clean, lightweight, open-source Event Management & RSVP SaaS built with Laravel 12.
Create events, publish public pages, collect RSVPs, and manage attendees — all self-hosted and open-source.

Perfect for:

School clubs

Campus communities

NGOs & student groups

Events & meetups

Mini SaaS builders

🚀 Features
For Organizers

Create & manage events

Public event pages (shareable links)

RSVP deadlines

Capacity limits

RSVP list with pagination

Guest check-in system

Full CRUD for events

Breeze authentication

For Guests

Public event page via /e/{slug}

Simple RSVP form

Duplicate-protection (email + event)

Mobile responsive

Status messages

Tech Stack

Laravel 12

PHP 8.2+

MySQL / PostgreSQL

TailwindCSS + Blade

Breeze Authentication

📁 Project Structure

This is a standard Laravel project:

project-root/
│
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
└── README.md


No /src directory — the Laravel app lives in the project root.

🛠️ Installation

Clone the repo:

git clone https://github.com/YOUR_USERNAME/event-rsvp-saas.git
cd rsvp-app


Install backend dependencies:

composer install


Install frontend dependencies:

npm install && npm run build


Copy .env:

cp .env.example .env


Generate key:

php artisan key:generate


Run migrations:

php artisan migrate


Start dev server:

composer run dev


Visit:

http://localhost:8000

🔑 Authentication & Access

This project uses Laravel Breeze.

Only authenticated users can create/manage events.

Guests can view events + RSVP publicly.

Events belong to a user and are restricted via authorization.

🔗 Route Overview
Organizer Routes (Auth Required)
Route	Method	Purpose
/dashboard	GET	Overview of events
/events	GET	List events
/events/create	GET	Event form
/events	POST	Create event
/events/{id}/edit	GET	Edit event
/events/{id}	PUT	Update event
/events/{id}	DELETE	Delete event
/events/{id}/rsvps	GET	View RSVPs
/rsvps/{id}/check-in	PATCH	Toggle attendee check-in
Public Routes
Route	Method	Purpose
/e/{slug}	GET	Public event page
/e/{slug}/rsvp	POST	Submit RSVP
📦 Database Schema
Events Table
Column	Type	Description
title	string	Event name
slug	string	Unique slug for public URL
start_at	datetime	Start time
end_at	datetime	Optional
capacity	integer	Optional
location	string	Optional
rsvp_deadline	datetime	Optional
is_public	boolean	Visibility
RSVPs Table
Column	Type	Description
name	string	Guest name
email	string	Unique per event
phone	string	Optional
status	string	pending/confirmed/cancelled
checked_in	boolean	Attendance
🎨 Included Views

Organizer:

Dashboard

Event index

Event create

Event edit

RSVP list

Guest:

Public event page

RSVP submission page

🧭 Roadmap

Future features you may add:

QR codes for event page

Export RSVPs to CSV

Event banner uploads

Email notifications for RSVPs

Calendar integration

Multiple organizers / teams

Stripe billing for SaaS mode

🤝 Contributing

PRs are welcome!
Open an issue if you want to suggest improvements.

📜 License

This project is open-source under the MIT License.
