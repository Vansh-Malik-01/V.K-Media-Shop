# V.k Media Shop

![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)

## Description

V.K Media Shop is your one-stop online destination for a seamless shopping experience. Discover a world of products, from the latest electronics and trending fashion to home essentials and unique finds. This project is a full-featured e-commerce platform built with a classic client-server architecture. The backend is powered by PHP, handling all business logic and database interactions with a MySQL database. The frontend is crafted with HTML5, CSS3, and JavaScript, utilizing the Bootstrap 5 framework for a responsive and modern user interface.

## Live Demo / Screenshot

**Live Demo:** [V.K Media Shop](https://vkmediashop.infinityfreeapp.com/)

![Project Screenshot](images/vk-media-shop.webp)

## Demo Credentials

To test the application's features from a user's perspective, you can log in with the following demo credentials:

*   **Email:** `vanshmalik.dev@gmail.com
`
*   **Password:** `123`

## Features

*   **User Authentication:** Secure user registration and login system.
*   **Product Catalog:** Browse products, view detailed descriptions, and search for specific items.
*   **Order Management:** Users can view their order history and check the details of each order.
*   **Admin Panel:** A comprehensive dashboard for administrators to manage products, categories, and view customer orders.
*   **Payment Integration:** Seamless and secure payment processing powered by the Razorpay API.

## Tech Stack

*   **Frontend:**
    *   HTML5
    *   CSS3
    *   JavaScript
    *   jQuery
    *   Bootstrap v5.0.2
*   **Backend:**
    *   PHP
*   **Database:**
    *   MySQL
*   **Payment Gateway:**
    *   Razorpay

## Prerequisites

Make sure you have a local server environment like XAMPP, WAMP, or MAMP installed and running.

## Installation & Setup

Follow these steps to set up the project on your local machine.

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/vanshmalik-dev/V.K-Media-Shop.git
    ```
2.  **Move the project folder** into your server's root directory (e.g., `htdocs` for XAMPP, `www` for WAMP).

3.  **Start Services:** Open your server's control panel (e.g., XAMPP Control Panel) and start the **Apache** and **MySQL** services.

4.  **Create the Database:** Open **phpMyAdmin** and create a new, empty database named `vk_media_shop`.

5.  **Import the Database:** Import the included `database.sql` file into the newly created `vk_media_shop` database.

6.  **Verify Database Connection:**
    The project is configured to connect to the database with the following credentials:
    *   **Host:** `localhost`
    *   **Username:** `root`
    *   **Password:** (empty)
    *   **Database Name:** `vk_media_shop`

    If your setup is different, update the credentials in the following files:
    *   `php/db.php`
    *   `management/php/db.php`

## Usage

Once the setup is complete, open your web browser and navigate to `http://localhost/CHAPTER%2022%20VK%20MEDIA%20SHOP/` (or the name you gave the project folder) to view the application.

## Contributing

Contributions are what make the open-source community such an amazing place to learn, inspire, and create. Any contributions you make are **greatly appreciated**.

If you have a suggestion that would make this better, please fork the repo and create a pull request. You can also simply open an issue with the tag "enhancement".

1.  Fork the Project
2.  Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3.  Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4.  Push to the Branch (`git push origin feature/AmazingFeature`)
5.  Open a Pull Request

## License

Distributed under the MIT License. See `LICENSE` for more information.

## Contact

Vansh Malik – [vanshmalik.dev@gmail.com
](mailto:vanshmalik.dev@gmail.com
)

LinkedIn: [https://www.linkedin.com/in/vansh-malik-coder](https://www.linkedin.com/in/vansh-malik-coder)
