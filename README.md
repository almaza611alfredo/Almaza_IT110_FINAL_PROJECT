# Personal Portfolio with Admin Dashboard

**IT 110 – Web Systems and Technologies (Final Project)**  
**Student:** Alfredo Almaza  
**Institution:** Caraga State University – Main Campus  
**Location:** Butuan City, Philippines  

A full-stack personal portfolio web application with a private admin dashboard built using the **Laravel Vue Starter Kit** (Laravel, Vue 3, Inertia.js, Tailwind CSS, FormKit, and Lucide icons). Visitors can view my profile, Information Systems skills, and published projects, or send a message through the contact form. As the portfolio owner, I can sign in to manage projects and view incoming inquiries in a private inbox.

---

## Features

### Public Portfolio (`/`)
- Sticky profile rail with avatar badge (`AA`), Information Systems bio, navigation links, and Admin Login access
- Skills & Technologies section tailored to Information Systems
- Dynamic Featured Projects grid pulled from the database
- Custom **obsidian-forest glassmorphism** UI (`#0A0C09`, `#1B1F1A`, `#2D3F0E`, `#8CB31D`) with ambient glass orbs

### Admin Dashboard (Owner Only)
- **Control Center (`Dashboard.vue`):** Asymmetric bento layout with quick navigation to Manage Projects, Open Inbox, and a Live Site preview card.
- **Manage Projects (`ManageProjects.vue`):** Create, edit, filter/search, and delete portfolio projects using **FormKit** inside a collapsible top drawer, backed by server-side validation via Laravel Form Requests (`StoreProjectRequest` / `UpdateProjectRequest`). Changes reflect immediately on the public portfolio.
- **Owner Access Control:** Protected by `auth`, `verified`, and custom `owner` middleware that checks the signed-in user's email against `config('app.portfolio_owner_email')`.

### Bonus Modules
- **Contact & Inbox (`Inbox.vue` & `MessageController.php`):** Visitors can submit inquiries via the public contact form (`POST /contact`). Submissions are saved to the database and displayed in a split-pane reader where messages can be searched, filtered (**All / Unread / Read**), marked as read (`PATCH /inbox/{message}/read`), replied to via email, or deleted (`DELETE /inbox/{message}`).

---

## Tech Stack
- **Backend:** Laravel (PHP) & Inertia.js
- **Frontend:** Vue 3, TypeScript, Tailwind CSS
- **Forms & Validation:** FormKit (frontend) & Laravel Form Requests (server-side)
- **Icons:** Lucide Vue Next
- **Local Environment:** Laravel Herd (Windows)
- **Database:** SQLite / MySQL

---

## Setup & Installation

### 1. Clone the repository
```bash
git clone [https://github.com/almaza611alfredo/Almaza_IT110_FINAL_PROJECT.git](https://github.com/almaza611alfredo/Almaza_IT110_FINAL_PROJECT.git)
cd Almaza_IT110_FINAL_PROJECT
