////////////////////////
// TOPのNEWS
////////////////////////
$(document).ready(function ($) {
	let currentIndex = 0 // 現在のインデックス
	const itemsCount = $('.news-item').length // ニュースアイテムの総数

	// すべてのニュースアイテムを非表示にする
	$('.news-item').hide()

	// 最初のニュースアイテムを表示する
	$('#news-item-0').fadeIn()

	function showNextItem() {
		// 現在のニュースアイテムを非表示にし、非表示処理が完了したら次のニュースアイテムを表示する
		$('#news-item-' + currentIndex).fadeOut(function () {
			// 次のニュースアイテムのインデックスを計算する
			currentIndex = (currentIndex + 1) % itemsCount
			// 次のニュースアイテムを表示する
			$('#news-item-' + currentIndex).fadeIn()

			// 6秒後に次のアイテムを表示する
			setTimeout(showNextItem, 6000)
		})
	}

	// 6秒後に次のアイテムを表示する
	setTimeout(showNextItem, 6000)
})

////////////////////////
// フェードイン
////////////////////////
$(document).ready(function ($) {
	// フェードインさせたい要素を選択
	var elements = $('.fadein')
	var offset = 150 // オフセット値（ピクセル単位）

	// スクロールイベントを設定
	$(window).on('scroll', function () {
		elements.each(function () {
			// 要素の位置を取得
			var elementTop = $(this).offset().top
			var elementHeight = $(this).outerHeight()
			var windowHeight = $(window).height()
			var windowScrollTop = $(window).scrollTop()

			// 要素が画面内に入る前にクラスを追加
			if (
				windowScrollTop + windowHeight > elementTop + offset &&
				windowScrollTop < elementTop + elementHeight - offset
			) {
				$(this).addClass('visible')
			}
		})
	})

	// 初回のチェックを行う
	$(window).trigger('scroll')
})

////////////////////////
// TOPのaboutのフェードイン
////////////////////////
$(document).ready(function () {
	var aboutOffset = $('#about').offset().top
	var windowHeight = $(window).height()
	var triggerOffset = 400 // トリガーを遅らせるためのオフセット
	var elements = ['.about__title', '.about__text', '.about__button']
	var delay = 200 // それぞれ1秒遅れでfadein

	$(window).on('scroll', function () {
		var scrollTop = $(window).scrollTop()

		if (scrollTop + windowHeight > aboutOffset + triggerOffset) {
			elements.forEach(function (element, index) {
				setTimeout(function () {
					$(element).addClass('fade-in')
				}, delay * index)
			})
		}
	})
})
