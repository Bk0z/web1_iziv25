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
    <form class="inputBorderForm" id="contactForm">
        <div>
            <label class="row" for="name">Ваше имя:
            <input type="text" name="name" id="name" class="input0range"></label>
        </div>

        <div class="flex-input-text">
            <label class="group-label">Как Вам удобно получить ответ:</label>

            <div class="option-row">
                <input type="radio" name="question" value="по почте" id="question1">
                <label for="question1">по почте</label>
            </div>

            <div class="option-row">
                <input type="radio" name="question" value="по телефону" id="question2" checked>
                <label for="question2">по телефону</label>
            </div>

            <div class="option-row">
                <input type="radio" name="question" value="не нужно отвечать" id="question3">
                <label for="question3">не нужно отвечать</label>
            </div>
        </div>

        <div class="flex-input-text">
            <label for="user_category">Укажите тему вопроса</label>
            <select name="category" id="user_category" class="input0range">
                <option value="Работа">Работа</option>
                <option value="Семья">Семья</option>
                <option value="uni-dubna">Университет</option>
                <option value="business">Коммерческое предложение</option>
                <option value="other_questions">Другие вопросы</option>
            </select>
        </div>

        <div class="flex-input-text">
            <label class="group-label">И еще один вопрос?</label>

            <div class="option-row">
                <input type="checkbox" id="checkbox1" name="checkbox" value="может так">
                <label for="checkbox1">может так</label>
            </div>

            <div class="option-row">
                <input type="checkbox" id="checkbox2" name="checkbox" value="или не так">
                <label for="checkbox2">или не так</label>
            </div>

            <div class="option-row">
                <input type="checkbox" id="checkbox3" name="checkbox" value="иначе">
                <label for="checkbox3">иначе</label>
            </div>
        </div>

        <div>
            <label class="row" for="user_email">Адрес почты:
            <input type="text" name="email" id="user_email" class="input0range"></label>
        </div>

        <div>
            <label class="row" for="user_phone">Номер телефона:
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
            <textarea name="message" id="message" cols="30" rows="5"></textarea>
        </div>

        <div>
            <input type="submit" value="отправить" class="inputBorderForm">
        </div>

    </form>

    <div class="inputBorderForm" id="result" style="display: none;">
        <h2>Проверьте свои данные</h2>
        <div id="resultContent"></div>
    </div>

    <script>
        const contactForm = document.getElementById('contactForm');

        contactForm.addEventListener('submit', function (event) {
            event.preventDefault();

            const question = document.querySelector(
                'input[name="question"]:checked'
            )?.value || '-';

            const checkboxes = Array.from(
                document.querySelectorAll('input[name="checkbox"]:checked')
            ).map(function (checkbox) {
                return checkbox.value;
            });

            const resultHTML =
                '<b>Имя:</b> ' + (document.getElementById('name').value || '-') + '<br>' +
                '<b>Почта:</b> ' + (document.getElementById('user_email').value || '-') + '<br>' +
                '<b>Телефон:</b> ' + (document.getElementById('user_phone').value || '-') + '<br>' +
                '<b>Тема:</b> ' + document.getElementById('user_category').value + '<br>' +
                '<b>Способ ответа:</b> ' + question + '<br>' +
                '<b>Дополнительно:</b> ' + (checkboxes.join(', ') || '-') + '<br>' +
                '<b>Сообщение:</b> ' + (document.getElementById('message').value || '-');

            document.getElementById('resultContent').innerHTML = resultHTML;
            document.getElementById('result').style.display = 'block';
        });
    </script>
    <?php require 'footer.html'; ?>
</body>
</html>
