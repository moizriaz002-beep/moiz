<?php
require_once __DIR__ . '/auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Client Funnel</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <h1>Client Funnel</h1>
    <div class="topbar-actions">
        <input type="search" id="searchInput" placeholder="Search name or project…">
        <button id="addClientBtn" class="btn btn-primary">+ Add Client</button>
        <a href="logout.php" class="btn btn-ghost">Log out</a>
    </div>
</header>

<main class="board" id="board">
    <section class="column" data-status="lead">
        <h2>New Lead <span class="count" id="count-lead">0</span></h2>
        <div class="cards" id="cards-lead"></div>
    </section>
    <section class="column" data-status="contacted">
        <h2>Contacted <span class="count" id="count-contacted">0</span></h2>
        <div class="cards" id="cards-contacted"></div>
    </section>
    <section class="column" data-status="active">
        <h2>Active Client <span class="count" id="count-active">0</span></h2>
        <div class="cards" id="cards-active"></div>
    </section>
    <section class="column" data-status="past">
        <h2>Past Client <span class="count" id="count-past">0</span></h2>
        <div class="cards" id="cards-past"></div>
    </section>
</main>

<div class="modal-backdrop" id="modalBackdrop">
    <form class="modal" id="clientForm">
        <h2 id="modalTitle">Add Client</h2>
        <input type="hidden" id="clientId">

        <label>Name
            <input type="text" id="f_name" required>
        </label>

        <div class="row">
            <label>Platform
                <select id="f_platform">
                    <option value="fiverr">Fiverr</option>
                    <option value="whatsapp">WhatsApp</option>
                    <option value="instagram">Instagram</option>
                    <option value="other">Other</option>
                </select>
            </label>
            <label>Stage
                <select id="f_status">
                    <option value="lead">New Lead</option>
                    <option value="contacted">Contacted</option>
                    <option value="active">Active Client</option>
                    <option value="past">Past Client</option>
                </select>
            </label>
        </div>

        <label>Chat link
            <input type="url" id="f_chat_link" placeholder="https://…" required>
        </label>

        <label>Project name
            <input type="text" id="f_project_name">
        </label>

        <label>Project description
            <textarea id="f_project_description" rows="2"></textarea>
        </label>

        <div class="row">
            <label>Budget
                <input type="text" id="f_budget" placeholder="e.g. $200">
            </label>
            <label>Deadline
                <input type="date" id="f_deadline">
            </label>
        </div>

        <label>Follow up on
            <input type="date" id="f_follow_up_date">
        </label>

        <label>Notes
            <textarea id="f_notes" rows="3"></textarea>
        </label>

        <div class="modal-actions">
            <button type="button" id="deleteBtn" class="btn btn-danger" hidden>Delete</button>
            <div class="spacer"></div>
            <button type="button" id="cancelBtn" class="btn btn-ghost">Cancel</button>
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
</div>

<script src="assets/app.js"></script>
</body>
</html>
