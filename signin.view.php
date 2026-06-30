<?php

$title = "Sign in page";

require_once './src/layouts/header.php';
?>



<main>
    <div>
        <h2 style="text-align: center;">
            Registration page
        </h2>
        <div>
            <p>
                <form method="post" action="/controllers/signin.php">
                    <input type="text" name="test">
                    <button>GO</button>
                </form>
            </p>
        </div>
    </div>
</main>








<?php
require_once './src/layouts/header.php';