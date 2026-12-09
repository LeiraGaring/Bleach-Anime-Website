
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $favorite = trim($_POST["favorite"] ?? "");
    $message = trim($_POST["message"] ?? "");

    $success = false;
    $error = "";

    if ($name == "" || $favorite == "" || $message == "") {
        $error = "Please complete all fields.";
    }
    elseif (mb_strlen($name) > 60 || mb_strlen($message) > 1000) {
        $error = "Your input is too long.";
    }
    else {
        $file = fopen("messages.csv", "a");

        if ($file) {
            flock($file, LOCK_EX);

            fputcsv($file, [
                date("Y-m-d H:i:s"),
                $name,
                $favorite,
                $message
            ]);

            flock($file, LOCK_UN);
            fclose($file);

            $success = true;
        }
        else {
            $error = "Unable to save your message.";
        }
    }

} else {
    header("Location: index.html");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bleach | Message Status</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #101010;
            color: white;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 550px;
            background: #1c1c1c;
            padding: 45px 35px;
            text-align: center;
            border-top: 5px solid #e63939;
            box-shadow: 0 0 25px rgba(230, 57, 57, 0.15);
        }

        h1 {
            color: #e63939;
            font-size: 35px;
            margin-bottom: 20px;
        }

        h2 {
            margin-bottom: 15px;
            font-size: 22px;
        }

        p {
            color: #ccc;
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .success {
            color: #4ade80;
        }

        .error {
            color: #ff5555;
        }

        .details {
            background: #292929;
            padding: 20px;
            margin: 25px 0;
            text-align: left;
            border-left: 4px solid #e63939;
        }

        .details p {
            margin-bottom: 10px;
            overflow-wrap: anywhere;
        }

        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 13px 25px;
            background: #e63939;
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: white;
            color: #e63939;
        }

        .logo {
            font-size: 45px;
            font-weight: bold;
            letter-spacing: 5px;
            margin-bottom: 25px;
        }

        .logo span {
            color: #e63939;
        }

        @media (max-width: 500px) {
            .container {
                padding: 35px 20px;
            }

            h1 {
                font-size: 28px;
            }
        }

    </style>
</head>

<body>

<div class="container">

    <div class="logo">
        BLEACH<span>.</span>
    </div>

    <?php if ($success): ?>

        <h1 class="success">SUCCESS!</h1>

        <h2>Message Submitted</h2>

        <p>
            Thank you, 
            <strong><?php echo htmlspecialchars($name); ?></strong>!
        </p>

        <p>
            Your message has been successfully saved.
        </p>

        <div class="details">

            <p>
                <strong>Name:</strong>
                <?php echo htmlspecialchars($name); ?>
            </p>

            <p>
                <strong>Favorite Character:</strong>
                <?php echo htmlspecialchars($favorite); ?>
            </p>

            <p>
                <strong>Message:</strong>
                <?php echo nl2br(htmlspecialchars($message)); ?>
            </p>

        </div>

    <?php else: ?>

        <h1 class="error">OOPS!</h1>

        <h2>Submission Failed</h2>

        <p>
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php endif; ?>

    <a href="index.html" class="btn">
        BACK TO HOMEPAGE
    </a>

</div>

</body>
</html>
