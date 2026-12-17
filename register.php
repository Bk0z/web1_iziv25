<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Регистрация</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Petrona:ital,wght@0,100..900;1,100..900&family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="body">
    <?php require 'header.html'; ?>
    <header>
        <div class="input0range">
        <h1>Веб - технологии</h1>
        </div>
    </header>
    <form  class="inputBorderForm">
        <div>
            <label class="row" for="name">Ваше имя
            <input type="text" name="name" class="input0range"></label>
        </div>ы
        <div>
            <label class="row" for="email">Адрес почты
            <input type="text" name="email" id="user_email" class="input0range"></label>
        </div>
        <div>
            <label class="row" for="phone">Номер телефона
            <input type="text" name="phone" id="user_phone" class="input0range"></label>
        </div>
        <div class="flex-input-text"></div>
        <label>
            <input type="checkbox" id="checkbox" name="checkbox">
            Согласен на обработку персональных данных </label>
        </div>
        <div>
            <input type="submit" value="Зарегистрироваться" class="inputBorderForm">
        </div>




    </form>
    <?php require 'footer.html'; ?>
</body>
</html>
