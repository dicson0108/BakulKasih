# Bakul Kasih

Bakul Kasih lets clients check food pantry stock and request an item for pickup. Administrators can review requests and see which items are running low.

## Run on Windows with XAMPP

1. Copy the BakulKasih project folder to `C:\xampp\htdocs\BakulKasih`. This is the copy Apache serves, separate from the source checkout. Check that `index.php`, `database.sql`, `includes` and `assets` sit directly inside that folder.
2. Open the XAMPP Control Panel and click **Start** beside **Apache** and **MySQL**. Wait for both services to show as running.
3. **Reset warning.** Reimporting `database.sql` drops both `client_requests` and `food_items` in `bakul_kasih`. It removes every saved request and resets all stock to the sample quantities. Export any records you need to keep before importing.

   Open [phpMyAdmin](http://localhost/phpmyadmin/), select **Import**, choose `C:\xampp\htdocs\BakulKasih\database.sql` and click **Import** (or **Go**). The script creates the `bakul_kasih` database and seeds five food items.
4. The served copy of `includes\config.php` uses MySQL at `127.0.0.1`, user `root` and an empty password. If your XAMPP MySQL credentials differ, edit `DB_USER` and `DB_PASSWORD` in that file.
5. Open [Bakul Kasih](http://localhost/BakulKasih/). For the local admin demo, sign in with username `pantry_admin` and password `help2026`.

## Pages and inventory feed

| Destination | Local URL |
| --- | --- |
| Food Items | [index.php](http://localhost/BakulKasih/index.php) |
| Request Food | [request.php](http://localhost/BakulKasih/request.php) |
| Admin Login | [admin_login.php](http://localhost/BakulKasih/admin_login.php) |
| Admin Dashboard | [admin_dashboard.php](http://localhost/BakulKasih/admin_dashboard.php) |
| Inventory JSON | [inventory_json.php](http://localhost/BakulKasih/inventory_json.php) |

## Examiner walkthrough

Start with freshly seeded data and run T1–T4 in order. Use tomorrow’s date in Malaysia for pickup.

| Test | Steps | Expected result |
| --- | --- | --- |
| T1 · Valid request | On Food Items, choose **Request** for Rice. Enter `Aina Demo`, `0123456789`, quantity `2` and tomorrow’s pickup date. Submit. | Confirmation identifies Rice and quantity 2. Food Items shows Rice at 54. The admin dashboard shows one request for Aina Demo. |
| T2 · Excess stock | Request Rice again with the same name, phone and pickup date, and quantity `55`. Submit. | The quantity field explains that the request exceeds available stock. Rice stays at 54 and the dashboard still shows one request. |
| T3 · Protected dashboard | Open a fresh private browser window and paste the Admin Dashboard URL from the table. | The browser opens Admin Login. Request records are hidden until you sign in. |
| T4 · Remembered item | In the same browser window, open Food Items and choose **Request** for Cooking Oil. Leave via **Food Items**, then return via the **Request Food** navigation link. | Cooking Oil is selected again. The browser’s cookie storage shows `bakul_kasih_item` for the path `/BakulKasih`. |

## Check the inventory response

Open the Inventory JSON URL, press **F12**, select **Network** and reload the page. Select the **inventory_json.php** request and open **Headers → Response Headers**. Check that `Content-Type` is `application/json; charset=utf-8` and `Cache-Control` is `no-store`. In **Response**, find Rice and verify that its quantity matches Food Items.

To reset the sample data, follow the import step again after reviewing the reset warning. Verify that Rice is back at 56 and the dashboard shows no requests.
