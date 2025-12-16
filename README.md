# Preacher Invitation Management System

A web-based system for SDA Church administrators and pastors to manage district churches, local churches, preachers, and preacher invitations.

## Prerequisites
- **XAMPP** installed (Apache & MySQL).

## Setup Instructions

### 1. Database Setup
1. Open XAMPP Control Panel and start **Apache** and **MySQL**.
2. Click "Admin" next to MySQL to open **phpMyAdmin** (or go to `http://localhost/phpmyadmin`).
3. Click **New** in the sidebar.
4. Enter `preacher_invitation_db` as the database name and click **Create**.
5. Select the database `preacher_invitation_db` from the sidebar.
6. Click the **Import** tab at the top.
7. Click **Choose File** and select the `db/schema.sql` file from this project folder:
   `C:\Users\ks\.gemini\antigravity\scratch\preacher_invitation_system\db\schema.sql`
8. Click **Go** (bottom of the page) to create the tables.

### 2. Configure Project
1. Copy the `preacher_invitation_system` folder CAREFULLY.
2. Navigate to your XAMPP installation folder (usually `C:\xampp\htdocs`).
3. Paste the folder there. You should have `C:\xampp\htdocs\preacher_invitation_system`.

### 3. Usage
1. Open your browser and go to:
   `http://localhost/preacher_invitation_system/public/`
2. **First Login (Admin Needed)**:
   Since there is no registration page (Admins create Pastors, and typically a seed Admin is needed), you must manually insert an admin into the database or run a small SQL query in phpMyAdmin "SQL" tab:

   ```sql
   INSERT INTO users (username, password, role, full_name, email) 
   VALUES ('admin', 'admin123', 'admin', 'System Admin', 'admin@example.com');
   ```

3. **Login**:
   - Username: `admin`
   - Password: `admin123`

### 4. Admin Workflow
1. Log in as Admin.
2. Go to **Districts** -> Create "Murehe".
3. Go to **Local Churches** -> Create "Muyumbu", "Murehe", etc., assigning them to the "Murehe" district.
4. Go to **Pastors** -> Create a Pastor account (e.g., `pastor1`, `pass123`), and assign them to "Murehe" District.

### 5. Pastor Workflow
1. Log out and Log in as the Pastor you created (`pastor1`).
2. Go to **Manage Preachers** -> Add preachers.
3. Go to **Create Invitation**:
   - Select one of your churches (Inviting).
   - Select a preacher.
   - Select the target church (Invited).
   - Send.
4. The Receiving Pastor (if you create another account for the other district) can log in and Approve/Reject it.
