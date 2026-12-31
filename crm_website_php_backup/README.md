# 🚀 Astra Web Portal Management System

This is a complete, modern, and fully responsive full-stack web application for managing the Astra Web Portal.

## 🔑 Default Authentication

**NOTE: Login credentials are now set in `includes/admin_credentials.php`.**

* **Username:** `astraadmin`
* **Password:** `admin@2k25` (Fallback check enabled in `auth.php`)

## 🛠️ Deployment Checklist (Hostinger)

1.  **Database:** Import the **`sql/schema.sql`** file.
2.  **Configuration:** Verify **`includes/config.php`** has the correct Hostinger DB credentials.
3.  **Upload:** Upload ALL files to the **`public_html/`** directory.
4.  **Permissions:** Set write permissions (755 or 777) recursively on the **`uploads/`** directory.
5.  **Test:** Access `/admin/` and log in.

---