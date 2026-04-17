<!DOCTYPE html>
<html>
<head>
    <?php echo $this->Html->charset(); ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $this->fetch('title'); ?></title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #363637;
        }
        .top-nav {
            max-width: 1120px;
            margin: 0 auto;
            padding: 20px;
        }
        .brand {
            color: #fda549 !important;
            font-size: 28px !important;
            font-weight: 700 !important;
        }
        .container {
            max-width: 1120px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 7px 14px 0 rgba(60, 66, 87, 0.1), 0 3px 6px 0 rgba(0, 0, 0, 0.07);
            padding: 20px;
        }
    </style>
</head>
<body>
    <nav class="top-nav">
        <span class="brand">Stergo</span>
    </nav>
    <main class="container">
        <?php echo $this->fetch('content'); ?>
    </main>
</body>
</html>
