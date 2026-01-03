# Mp3 Player Shop

A full-featured e-commerce web application developed in PHP for selling MP3 players and audio accessories. This system includes a responsive public-facing storefront and a comprehensive admin panel for management.

## Features

### Public Frontend
- **Homepage**: Features hero banners, featured products, latest blog posts, and newsletter subscription.
- **Product Catalog**: Browse and search key categories like MP3 Players, Hi-Res Audio, Headphones, and more.
- **Product Details**: Detailed view of products with images and pricing.
- **Blog Section**: Read the latest news and updates.
- **User Accounts**: Customer registration and login (implied).

### Admin Panel
- **Dashboard**: Overview of store performance.
- **Product Management**: Add, edit, delete, and view products.
- **Category Management**: Organize products into categories.
- **Order Management**: View and process customer orders.
- **User Management**: Manage administrative and customer accounts.
- **Content Management**: Manage blogs, banners, and other site content.
- **Affiliate Program**: Manage affiliates and programs.

## Technologies Used
- **Backend**: PHP (Native)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache (via XAMPP/WAMP/MAMP)

## Installation

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/shreeprasaddas/Mp3_player_Shop.git
    ```

2.  **Move to Web Server Directory**
    -   Move the project folder to your local web server directory (e.g., `htdocs` in XAMPP).

3.  **Database Setup**
    -   Create a new MySQL database named `mp3_player`.
    -   Import the provided SQL dump file (if available) or ensure the necessary tables (`products`, `users`, `orders`, `banners`, `blog_posts`, etc.) are created.
    -   *Note: Check `config/db.php` to verify database connection credentials.*

4.  **Configuration**
    -   Open `config/db.php` and ensure the database credentials match your local setup:
        ```php
        $host = 'localhost';
        $db   = 'mp3_player';
        $user = 'root';
        $pass = ''; // Your database password
        ```

5.  **Run the Application**
    -   Start your Apache and MySQL servers.
    -   Open your browser and navigate to:
        `http://localhost/path-to-project/` (e.g., `http://localhost/mp3/`)

## File Structure
-   `public/`: Contains public-facing files (index.php, css, js).
-   `admin/`: Admin panel scripts and assets.
-   `config/`: Configuration files (database connection).
-   `includes/`: Reusable code snippets (headers, footers).
-   `assets/`: Images and other static media.
-   `templates/`: HTML templates.

## Contributing
Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change.

## License
[MIT](https://choosealicense.com/licenses/mit/)
