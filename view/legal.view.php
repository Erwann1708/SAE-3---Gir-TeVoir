<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - GIR & te voir</title>
    <link rel="stylesheet" href="../view/design/aidestyle.css"> 
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
    
    <style>
        .legal-container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            line-height: 1.6;
            color: #2c3e50;
        }
        .legal-container h3 {
            color: #6c5ce7;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-top: 30px;
        }
        .legal-container ul {
            margin-left: 20px;
        }
    </style>
</head>
<body>

    <?php 
      include_once(__DIR__ . '/menuFooter.view.php'); 
    ?>

    <main>
        <div class="legal-container">
            <h1 style="text-align:center; margin-bottom:40px; color:#2c3e50;"><?php echo $pageTitle; ?></h1>
            
            <div class="legal-content">
                <?php echo $content; ?>
            </div>
        </div>
    </main>
<?php include_once(__DIR__ . '/waves.view.php'); ?>
    <?php 
      include_once(__DIR__ . '/footer.view.php'); 
    ?>

</body>
</html>