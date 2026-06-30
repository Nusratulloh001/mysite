<?php

$title = "Log in page";

require_once './src/layouts/header.php';
?>



<main>
    <div>
        <h2 style="text-align: center;">
            Login Page
        </h2>
        <div>
            <p>
                <form method="post" action="/controllers/login.php">
                    <input type="text" name="test">
                    <button>GO</button>
                </form>
            </p>
        </div>
    </div>
</main>








<?php
require_once './src/layouts/header.php';