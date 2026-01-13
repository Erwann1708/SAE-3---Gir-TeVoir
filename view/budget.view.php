<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget - GIR & te voir</title>
    <link rel="stylesheet" href="/view/design/budgetstyle.css">
    <link rel="icon" type="image/png" href="../view/img/logo_app.png">
</head>
<body>

    <?php 
      $pageTitle = "Budget"; 
      include_once(__DIR__ . '/menu.view.php'); 
    ?>

    <main class="content-area">
        <nav class="breadcrumb">
            <a href="/controler/home.ctrl.php">Accueil</a> 
            <span class="separator">></span> 
            <span class="current">Budget</span>
        </nav>

        <section class="period-selector">
            <div class="filter-tabs">
                <button class="tab-btn active" onclick="setMode('month')">Mois</button>
                <button class="tab-btn" onclick="setMode('year')">Année</button>
                <button class="tab-btn" onclick="setMode('day')">Jour</button>
            </div>

            <div class="nav-bar">
                <button class="arrow" id="prevDate">◀</button>
                <div class="date-display-box" id="dateTrigger">
                    <span id="displayDate">3 mars 2026</span>
                    <input type="date" id="hiddenCalendar" class="calendar-hidden">
                </div>
                <button class="arrow" id="nextDate">▶</button>
            </div>
        </section>

        <section class="balance-display">
            <div class="circle-container">
                <div class="balance-circle">
                    <span class="amount">XXX€</span>
                    <span class="label">restant</span>
                </div>
            </div>
        </section>

        <div class="budget-actions">
            <button class="btn-budget" id="btnIncome">
                <span class="icon-circle">+</span> Revenu
            </button>
            <button class="btn-budget" id="btnExpense">
                <span class="icon-circle">-</span> Dépense
            </button>
        </div>

        <section class="category-section">
            <div class="category-card">
                <div class="item">
                    <span class="icon-box yellow">🏠</span> 
                    <span class="item-name">Loyer</span> 
                    <span class="price">XX€</span>
                </div>
                <div class="item">
                    <span class="icon-box blue">🛒</span> 
                    <span class="item-name">Courses</span> 
                    <span class="price">XX€</span>
                </div>
                <div class="item">
                    <span class="icon-box green">➕</span> 
                    <span class="item-name">Médicaments</span> 
                    <span class="price">XX€</span>
                </div>
                <div class="item">
                    <span class="icon-box orange">🩹</span> 
                    <span class="item-name">Matériel médical</span> 
                    <span class="price">XX€</span>
                </div>
                <div class="item">
                    <span class="icon-box grey">〰️</span> 
                    <span class="item-name">Divers</span> 
                    <span class="price">XX€</span>
                </div>
            </div>

            <div class="chat-card-budget">
                <h3 class="chat-header-pc">
                    <span class="bot-icon">🤖</span> Avez vous des questions ?
                </h3>
                <div class="chat-body-pc">
                    <div class="chat-input-wrapper">
                        <input type="text" placeholder="Posez votre question ici !">
                        <button class="chat-send-btn">✈️</button>
                    </div>
                </div>
            </div>
        </section>

        <section class="history-container">
            <div class="history-header">
                <span>Historique</span>
                <span class="chevron">∨</span>
            </div>
            <div class="history-body">
                <p class="empty-text">Aucun historique à afficher</p>
            </div>
        </section>
    </main>

    </body>
</html>