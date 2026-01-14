<?php get_header(); ?>
<main>

<h1>TEST222</h1>
<!-- Основной контент -->
<section>
<h2>Основной контент</h2>

<article>
<h3>Заголовки разных уровней</h3>
<h1>Заголовок 1 уровня</h1>
<h2>Заголовок 2 уровня</h2>
<h3>Заголовок 3 уровня</h3>
<h4>Заголовок 4 уровня</h4>
<h5>Заголовок 5 уровня</h5>
<h6>Заголовок 6 уровня</h6>
</article>

<article>
<h3>Текстовые элементы</h3>
<p>Это обычный абзац текста. <strong>Этот текст выделен жирным</strong>, а <em>этот текст выделен курсивом</em>.</p>
<p>Текст может быть <mark>выделенным</mark>, <small>маленьким</small>, <del>удаленным</del> или <ins>вставленным</ins>.</p>
<p>Формулы: H<sub>2</sub>O и x<sup>2</sup> + y<sup>2</sup> = z<sup>2</sup></p>
<p>Цитата: <q>Знание - сила</q></p>
<blockquote>
Это длинная цитата. Она может занимать несколько строк и обычно выделяется отступами.
Используется для выделения важных мыслей или цитирования других источников.
</blockquote>
<p>Адрес: <address>ул. Примерная, д. 123, г. Образцовый</address></p>
</article>

<article>
<h3>Списки</h3>
<div class="list-container">
<div>
<h4>Маркированный список</h4>
<ul>
<li>Первый пункт</li>
<li>Второй пункт</li>
<li>Третий пункт</li>
<li>Вложенный список:
<ul>
<li>Подпункт 1</li>
<li>Подпункт 2</li>
</ul>
</li>
</ul>
</div>
<div>
<h4>Нумерованный список</h4>
<ol>
<li>Первый пункт</li>
<li>Второй пункт</li>
<li>Третий пункт</li>
<li>Вложенный список:
<ol type="a">
<li>Подпункт a</li>
<li>Подпункт b</li>
</ol>
</li>
</ol>
</div>
<div>
<h4>Список определений</h4>
<dl>
<dt>HTML</dt>
<dd>Язык разметки для создания веб-страниц</dd>
<dt>CSS</dt>
<dd>Язык стилей для оформления веб-страниц</dd>
<dt>JavaScript</dt>
<dd>Язык программирования для создания интерактивных веб-страниц</dd>
</dl>
</div>
</div>
</article>

<article>
<h3>Таблицы</h3>
<table>
<caption>Пример таблицы с данными</caption>
<thead>
<tr>
<th>Имя</th>
<th>Возраст</th>
<th>Город</th>
<th>Профессия</th>
</tr>
</thead>
<tbody>
<tr>
<td>Иван Иванов</td>
<td>28</td>
<td>Москва</td>
<td>Разработчик</td>
</tr>
<tr>
<td>Мария Петрова</td>
<td>32</td>
<td>Санкт-Петербург</td>
<td>Дизайнер</td>
</tr>
<tr>
<td>Алексей Сидоров</td>
<td>25</td>
<td>Казань</td>
<td>Менеджер</td>
</tr>
</tbody>
<tfoot>
<tr>
<td colspan="4">Всего записей: 3</td>
</tr>
</tfoot>
</table>
</article>

<article>
<h3>Формы</h3>
<form>
<div class="form-group">
<label for="name">Имя:</label>
<input type="text" id="name" name="name" placeholder="Введите ваше имя">
</div>

<div class="form-group">
<label for="email">Email:</label>
<input type="email" id="email" name="email" placeholder="Введите ваш email">
</div>

<div class="form-group">
<label for="password">Пароль:</label>
<input type="password" id="password" name="password" placeholder="Введите пароль">
</div>

<div class="form-group">
<label for="phone">Телефон:</label>
<input type="tel" id="phone" name="phone" placeholder="Введите номер телефона">
</div>

<div class="form-group">
<label for="birthdate">Дата рождения:</label>
<input type="date" id="birthdate" name="birthdate">
</div>

<div class="form-group">
<label for="color">Любимый цвет:</label>
<input type="color" id="color" name="color">
</div>

<div class="form-group">
<label for="country">Страна:</label>
<select id="country" name="country">
<option value="">Выберите страну</option>
<option value="ru">Россия</option>
<option value="by">Беларусь</option>
<option value="kz">Казахстан</option>
<option value="ua">Украина</option>
</select>
</div>

<div class="form-group">
<label>Интересы:</label>
<div>
<input type="checkbox" id="sports" name="interests" value="sports">
<label for="sports">Спорт</label>
</div>
<div>
<input type="checkbox" id="music" name="interests" value="music">
<label for="music">Музыка</label>
</div>
<div>
<input type="checkbox" id="books" name="interests" value="books">
<label for="books">Книги</label>
</div>
</div>

<div class="form-group">
<label>Пол:</label>
<div>
<input type="radio" id="male" name="gender" value="male">
<label for="male">Мужской</label>
</div>
<div>
<input type="radio" id="female" name="gender" value="female">
<label for="female">Женский</label>
</div>
</div>

<div class="form-group">
<label for="message">Сообщение:</label>
<textarea id="message" name="message" rows="4" placeholder="Введите ваше сообщение"></textarea>
</div>

<div class="form-group">
<label for="file">Загрузить файл:</label>
<input type="file" id="file" name="file">
</div>

<div class="form-group">
<label for="range">Уровень удовлетворенности:</label>
<input type="range" id="range" name="range" min="0" max="10">
</div>

<button type="submit">Отправить</button>
<button type="reset">Сбросить</button>
</form>
</article>

<article>
<h3>Медиа-элементы</h3>
<div class="media-container">
<div class="media-item">
<h4>Изображение</h4>
<img src="https://via.placeholder.com/400x300" alt="Пример изображения">
</div>
<div class="media-item">
<h4>Видео</h4>
<video controls width="100%">
<source src="#" type="video/mp4">
Ваш браузер не поддерживает видео тег.
</video>
</div>
<div class="media-item">
<h4>Аудио</h4>
<audio controls>
<source src="#" type="audio/mpeg">
Ваш браузер не поддерживает аудио тег.
</audio>
</div>
</div>
</article>

<article>
<h3>Интерактивные элементы</h3>

<div class="details-container">
<details>
<summary>Подробнее о HTML</summary>
<p>HTML (HyperText Markup Language) - это стандартный язык разметки для создания веб-страниц.</p>
</details>

<details open>
<summary>Подробнее о CSS</summary>
<p>CSS (Cascading Style Sheets) - это язык стилей, используемый для описания внешнего вида документа, написанного на HTML.</p>
</details>
</div>

<div class="progress-container">
<label for="progress">Прогресс загрузки:</label>
<progress id="progress" value="75" max="100">75%</progress>
</div>
</article>

<article>
<h3>Код и предварительно отформатированный текст</h3>
<p>Пример встроенного кода: <code>console.log("Hello, World!");</code></p>

<p>Пример блока кода:</p>
<pre><code>
function greet(name) {
    return "Hello, " + name + "!";
}

let message = greet("World");
console.log(message);
</code></pre>
</article>

<article>
<h3>Рисунки с подписями</h3>
<div class="figure-container">
<figure>
<img src="https://via.placeholder.com/300x200" alt="Пример изображения 1">
<figcaption>Рисунок 1: Пример изображения с подписью</figcaption>
</figure>
<figure>
<img src="https://via.placeholder.com/300x200" alt="Пример изображения 2">
<figcaption>Рисунок 2: Еще один пример изображения с подписью</figcaption>
</figure>
</div>
</article>
</section>

<!-- Боковая панель -->
<aside>
<h3>Боковая панель</h3>
<p>Это боковая панель, которая обычно содержит дополнительную информацию, ссылки или рекламу.</p>

<h4>Полезные ссылки</h4>
<ul>
<li><a href="#">Ссылка 1</a></li>
<li><a href="#">Ссылка 2</a></li>
<li><a href="#">Ссылка 3</a></li>
<li><a href="#">Ссылка 4</a></li>
</ul>

<h4>Архив</h4>
<ul>
<li><a href="#">Январь 2023</a></li>
<li><a href="#">Февраль 2023</a></li>
<li><a href="#">Март 2023</a></li>
</ul>

<h4>Категории</h4>
<ul>
<li><a href="#">HTML</a></li>
<li><a href="#">CSS</a></li>
<li><a href="#">JavaScript</a></li>
<li><a href="#">Веб-дизайн</a></li>
</ul>
</aside>
</main>
<?php get_footer(); ?>

