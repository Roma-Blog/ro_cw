<?php
// This file is generated. Do not modify it manually.
return array(
	'benefit-item' => array(
		'apiVersion' => 3,
		'name' => 'my-theme/benefit-item',
		'title' => 'Элемент преимущества',
		'category' => 'design',
		'icon' => 'star-half',
		'description' => 'Одно преимущество с иконкой и текстом',
		'parent' => array(
			'my-theme/benefits'
		),
		'keywords' => array(
			'преимущество',
			'фича',
			'иконка'
		),
		'version' => '1.0.0',
		'supports' => array(
			'html' => false,
			'inserter' => true,
			'reusable' => false,
			'lock' => false
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'description' => array(
				'type' => 'string',
				'default' => ''
			),
			'media' => array(
				'type' => 'object',
				'default' => array(
					'id' => 0,
					'url' => '',
					'alt' => '',
					'caption' => '',
					'sizes' => array(
						
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./editor.css',
		'style' => 'file:./style-index.css'
	),
	'benefits' => array(
		'apiVersion' => 3,
		'name' => 'my-theme/benefits',
		'title' => 'Блок преимуществ',
		'category' => 'design',
		'icon' => 'star-filled',
		'description' => 'Секция с преимуществами в колонках',
		'keywords' => array(
			'преимущества',
			'фичи',
			'колонки'
		),
		'version' => '1.0.0',
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => false
			)
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Преимущества'
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css'
	),
	'blog-posts' => array(
		'apiVersion' => 3,
		'name' => 'my-theme/blog-posts',
		'title' => 'Статьи из блога',
		'category' => 'widgets',
		'icon' => 'star-filled',
		'description' => 'Статьи из раздела блог',
		'keywords' => array(
			'блог',
			'посты'
		),
		'version' => '1.0.0',
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => false
			)
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Статьи из блога'
			),
			'category' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'faq' => array(
		'apiVersion' => 3,
		'name' => 'my-theme/faq',
		'title' => 'Блок FAQ',
		'category' => 'design',
		'icon' => 'star-filled',
		'description' => 'Секция с FAQ',
		'keywords' => array(
			'faq',
			'вопросы',
			'ответы'
		),
		'version' => '1.0.0',
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => false
			)
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'FAQ'
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css'
	),
	'faq-item' => array(
		'apiVersion' => 3,
		'name' => 'my-theme/faq-item',
		'title' => 'Элемент FAQ',
		'category' => 'design',
		'icon' => 'star-half',
		'description' => 'Одно FAQ с вопросом и ответом',
		'parent' => array(
			'my-theme/faq'
		),
		'keywords' => array(
			'faq',
			'вопрос',
			'ответ'
		),
		'version' => '1.0.0',
		'supports' => array(
			'html' => false,
			'inserter' => true,
			'reusable' => false,
			'lock' => false
		),
		'attributes' => array(
			'answer' => array(
				'type' => 'string',
				'default' => ''
			),
			'question' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./editor.css',
		'style' => 'file:./style-index.css'
	),
	'form-order' => array(
		'apiVersion' => 3,
		'name' => 'my-theme/form-order',
		'title' => 'Форма заказа (имя и телефон)',
		'category' => 'design',
		'icon' => 'star-filled',
		'description' => 'Секция с формой заказа',
		'keywords' => array(
			'форма',
			'заказ',
			'заказать'
		),
		'version' => '1.0.0',
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => false
			)
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Заказать услугу'
			),
			'subtitle' => array(
				'type' => 'string',
				'default' => 'Оставьте свои контактные данные и мы свяжемся с вами в ближайшее время'
			),
			'text-btn' => array(
				'type' => 'string',
				'default' => 'Отправить'
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => array(
			'imask',
			'file:./view.js'
		)
	),
	'gallery' => array(
		'apiVersion' => 3,
		'name' => 'my-theme/gallery',
		'title' => 'Галерея плиток',
		'category' => 'media',
		'icon' => 'format-gallery',
		'description' => 'Адаптивная галерея изображений в виде плиток',
		'keywords' => array(
			'галерея',
			'изображения',
			'плитки'
		),
		'version' => '1.0.0',
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => false
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'attributes' => array(
			'images' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Галерея'
			),
			'galleryType' => array(
				'type' => 'string',
				'default' => 'grid'
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => array(
			'itc-slider-style',
			'file:./style-index.css'
		),
		'render' => 'file:./render.php',
		'viewScript' => array(
			'itc-slider-script',
			'file:./view.js'
		)
	),
	'reviews-block' => array(
		'apiVersion' => 3,
		'name' => 'my-theme/reviews-block',
		'title' => 'Блок отзывов',
		'category' => 'widgets',
		'icon' => 'star-filled',
		'description' => 'Вывод отзывов по категориям',
		'keywords' => array(
			'отзывы',
			'reviews',
			'клиенты'
		),
		'version' => '1.0.0',
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => false
			)
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Отзывы наших клиентов'
			),
			'className' => array(
				'type' => 'string',
				'default' => ''
			),
			'category' => array(
				'type' => 'string',
				'default' => ''
			),
			'postsPerPage' => array(
				'type' => 'number',
				'default' => 6
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => array(
			'itc-slider-style',
			'file:./style-index.css'
		),
		'render' => 'file:./render.php',
		'viewScript' => array(
			'itc-slider-script',
			'file:./view.js'
		)
	),
	'services-list' => array(
		'apiVersion' => 3,
		'name' => 'my-theme/services-list',
		'title' => 'Список услуг',
		'category' => 'media',
		'icon' => 'star',
		'description' => 'Список услуг в виде плиток, выводит выбраные услуги на странице.',
		'keywords' => array(
			'услуги',
			'сервисы',
			'список'
		),
		'version' => '1.0.0',
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => false
			)
		),
		'attributes' => array(
			'selectedServices' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Наши услуги'
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'stages-work' => array(
		'apiVersion' => 3,
		'name' => 'my-theme/stages-work',
		'title' => 'Этапы работы',
		'category' => 'design',
		'icon' => 'star-filled',
		'description' => 'Секция с этапами работы',
		'keywords' => array(
			'этапы',
			'работа',
			'процесс'
		),
		'version' => '1.0.0',
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => false
			)
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Этапы работы'
			),
			'media' => array(
				'type' => 'object',
				'default' => array(
					'id' => 0,
					'url' => '',
					'alt' => '',
					'caption' => '',
					'sizes' => array(
						
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css'
	),
	'stages-work-item' => array(
		'apiVersion' => 3,
		'name' => 'my-theme/stage-work-item',
		'title' => 'Элемент этапов работы',
		'category' => 'design',
		'icon' => 'star-half',
		'description' => 'Один этап работы',
		'parent' => array(
			'my-theme/stages-work'
		),
		'keywords' => array(
			'этап',
			'работа',
			'процесс'
		),
		'version' => '1.0.0',
		'supports' => array(
			'html' => false,
			'inserter' => true,
			'reusable' => false,
			'lock' => false
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'description' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css'
	)
);
