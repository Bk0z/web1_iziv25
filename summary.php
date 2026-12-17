<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Контакты</title>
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
        <div class="flex-input-text">
            <p>Как Вам удобно получить ответ:</p>
            <label>
            <input type="radio" name="question" value="email id="question1" checked>
            по почте</label>
             <label>
            <input type="radio" name="question" value="phone" id="question2">
            по телефону</label>
             <label>
            <input type="radio" name="question" value="outher" id="question3">
            не нужно отвечать</label>
        </div>
        <div>
            <label for "question">Укажите тему вопроса</label>
            <select name="category" id="user_category" class="input0range">>
            <option value="work">Работа</option>
            <option value="family">Семья</option>
            <option value="uni-dubna">Университет</option>
            <option value="business">Коммерческое предложение</option>
            <option value="other_questions">Другие вопросы</option>
            </select>
        </div>
        <div class="flex-input-text">
            <p>И ещё один вопрос</p>
            <label>
            <input type="checkbox" id="checkbox" name="checkbox">
            может так </label>
            <label>
            <input type="checkbox" id="checkbox1" name="checkbox">
            или не так</label>
            <label>
            <input type="checkbox" id="checkbox2" name="checkbox">
            иначе</label>
        </div>
        <div>
            <label class="row" for="name">Ваше имя
            <input type="text" name="name" class="input0range"></label>
        </div>
        <div>
            <label class="row" for="email">Адрес почты
            <input type="text" name="email" id="user_email" class="input0range"></label>
        </div>
        <div>
            <label class="row" for="phone">Номер телефона
            <input type="text" name="phone" id="user_phone" class="input0range"></label>

            <script>
            const input = document.getElementById('user_phone');

            function handler() {
                alert('Спасибо!');
            }

            input.addEventListener('click', handler);
            </script>
        </div>
        <div>
            <label class="row" for="message">Сообщение:</label><br>
            <textarea name="message" id="user_message" cols="30" rows="5"></textarea>
        </div>
        <div>
            <input type="submit" value="Отправить" class="inputBorderForm">
        </div>
        <div>
            <button type="button" id="elem1">Красный фон</button>
            <button type="button" id="elem2">Жёлтый фон</button>
            <button type="button" id="elem3">Зеленый фон</button>
        </div>
        <script>
            document.getElementById('elem1').addEventListener('click', function () {
                document.body.style.backgroundColor = 'red';
            });

            document.getElementById('elem2').addEventListener('click', function () {
                document.body.style.backgroundColor = 'yellow';
            });

            document.getElementById('elem3').addEventListener('click', function () {
                document.body.style.backgroundColor = 'green';
            });
        </script>


    </form>
    <?php require 'footer.html'; ?>
</body>
</html>
