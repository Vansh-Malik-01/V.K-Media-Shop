<?php require("php/db.php");
require("php/base.php");
?>
<style>
    .dropdown-menu{
        box-shadow: 0px 3px 10px rgba(0, 0, 0, .23);
    }
    .d_c {
        list-style: none;
    }
    .d_menu{
        padding: 10px;
        padding-left: 20px;
    }

  

    .d_menu .col-3 {
        flex: 0 0 auto; /* Make columns shrink to fit content */
        width: auto; /* Ensure columns take only the space they need */
        padding: 5px 10px; /* Adjust padding as needed */
        margin-right: 10px; /* Add spacing between items */
        border: 1px solid #eee; /* Optional: Add borders for visual separation */
        border-radius: 5px; /* Optional: Add rounded corners */
        white-space: nowrap; /* Prevent category names from wrapping */

    }
    .d_menu .col-3 a{
        color: black;
        text-decoration: none;
        outline: none;
    }
    .d_menu .col-3 a:hover{
        text-decoration: ;
    }

@media(min-width:993px){
      .d_menu .row {
        display: flex; /* Enable flexbox for the row */
        flex-wrap: nowrap; /* Prevent items from wrapping to the next line */
        overflow: auto; /* Add horizontal scrollbar if needed */
        white-space: nowrap;
    }
}

@media(max-width:993px){
    .d_menu  {
        max-height: 300px;
        overflow-y: scroll;
    }
      .d_menu .row {
        display: flex; /* Enable flexbox for the row */
        flex-wrap: nowrap; /* Prevent items from wrapping to the next line */
        overflow: auto; /* Add horizontal scrollbar if needed */
        white-space: nowrap;
        flex-direction: column;
    }
}

   
</style>

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow sticky-top">
    <div class="container-fluid">
        <a href="<?php echo $domain; ?>" class="navbar-brand ms-3">
            <img src="<?php echo $domain; ?>images/logo2.png" alt="vkmedia_drive_logo" width="50">

            <?php
            if (!empty($_COOKIE['_aut_ui_'])) {
                $user_email = base64_decode($_COOKIE['_aut_ui_']);
                $get_data = $db->query("SELECT fullname FROM register WHERE email='$user_email'");
                $aa = $get_data->fetch_assoc();
                echo "| " . $aa['fullname'];
            }

            ?>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item me-4">
                    <a href="<?php echo $domain; ?>" class="nav-link active " aria-current="page">Home</a>
                </li>

                <li class="nav-item dropdown me-4 ">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Category
                    </a>
                    <div class="dropdown-menu d_menu" aria-labelledby="navbarDropdown">
                        <div class="row">
                            <?php

                            $check_table_query = "SHOW TABLES LIKE 'category'";
                            $result = $db->query($check_table_query);

                            if ($result->num_rows != 0) {

                                $data = $db->query("SELECT * FROM category");
                                $count = 0;
                                while ($aa = $data->fetch_assoc()) {
                                   if ($count % 4 == 0 && $count != 0) {
                                        echo '</div><div class="row ">';
                                    }
                                    echo '<div class="col-3 d_c mb-2"><a class="dropdown-item" href="'.$domain.'category/'.$aa['category_url'].'">'.$aa['category_name'].'</a></div>';
                                    $count++;
                                }
                            }

                            ?>
                        </div>
                    </div>
                </li>

                <li class="nav-item dropdown me-4">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Account
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">

                        <?php
                        if (empty($_COOKIE['_aut_ui_'])) {
                            echo '
                            <li><a class="dropdown-item" href="' . $domain . 'login">Login</a></li>
                            <li><a class="dropdown-item" href="' . $domain . 'register">Register</a></li>
                            ';
                        } else {
                            echo '
                            <li><a class="dropdown-item" href="' . $domain . 'my-order">My Orders</a></li>
                            <li><a class="dropdown-item" href="' . $domain . 'signout">Sign Out</a></li>
                            ';
                        }

                        ?>

                    </ul>
                </li>


                <li class="nav-item me-4">
                    <a href="<?php echo $domain; ?>about_us" class="nav-link" aria-current="page" target="blank">About us</a>
                </li>

                <li class="nav-item me-4">
                    <a href="<?php echo $domain; ?>policy" target="blank" class="nav-link " aria-current="page">Terms & Policy</a>
                </li>
                <base href="<?php echo $domain; ?>">

            </ul>

            <form class="d-flex ms-auto search_frm">
                <input type="search" placeholder="Search" aria-label="Search" class="form-control me-2 search">
                <button class="btn btn-outline-primary" type="submit">Search</button>
            </form>
        </div>
    </div>
</nav>

<script>
    var s_frm = document.getElementsByClassName("search_frm")[0];
    s_frm.onsubmit = function(e) {
        e.preventDefault();
        var s_query = document.getElementsByClassName("search")[0].value;
        location.href = "search_name/" + s_query;
    }
</script>

