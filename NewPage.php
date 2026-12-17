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
<body class="body theme-page">
    <button class="theme-toggle" type="button" onclick="toggleTheme()">
        <span class="theme-track">
            <span class="theme-thumb"></span>
        </span>
    </button>
    <?php require 'header.html'; ?>
    <header>
        <div class="input0range">
        <h1>Веб - технологии</h1>
        </div>
    </header>
    <form action="" method="get" class="inputBorderForm" id="announcement-form" enctype="multipart/form-data">
            <div>
                <label class="row" for="textarea_count">Количество полей</label>
                <input type="number" id="textarea_count" class="input0range">
            </div>
            <div id="textareas"></div>
            <div>
            <input type="submit" value="Создать" class="inputBorderForm">
            </div>
        </form>


        <div id="news"></div>
    <?php require 'footer.html'; ?>
        <script>
            const textareaCount = document.getElementById('textarea_count');
            const textareas = document.getElementById('textareas');
            const announcementForm = document.getElementById('announcement-form');

            function renderTextareas(count) {
                textareas.innerHTML =
                    '<textarea class="input0range" name="additional_text[]"></textarea>'.repeat(count);

                textareas.querySelectorAll('textarea').forEach((textarea, index) => {
                    textarea.value = localStorage.getItem(`additional_text_${index}`) || '';
                    textarea.addEventListener('blur', () => {
                        localStorage.setItem(`additional_text_${index}`, textarea.value);
                    });
                });
            }

            announcementForm.addEventListener('submit', event => {
                event.preventDefault();
                const count = Math.max(0, Math.floor(Number(textareaCount.value) || 0));

                renderTextareas(count);
            });
        </script>
        <script>
            function gecookie(name) {
                return localStorage.getItem(name);
            }

            function setcoockie(name, value) {
                localStorage.setItem(name, value);
            }

            function toggleTheme() {
                document.body.classList.toggle('dark-theme');
                setcoockie('theme', document.body.classList.contains('dark-theme') ? 'dark' : 'light');
            }

            if (gecookie('theme') === 'dark') {
                document.body.classList.add('dark-theme');
            }
        </script>

</body>
</html>
