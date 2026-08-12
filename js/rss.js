// RSS読み込み
// http://on-ze.com/archives/5062
// http://cly7796.net/wp/javascript/ajax-get-xml/

$(function (){
	news();
});

var news = function() {
	$.ajax({
		url: 'https://www.gion-kurashita.com/rss.php',
		dataType: 'xml',
		success: function(data) {
			// 取得件数
			var getCount = 5;
			if ($('item', data).length < getCount) {
				getCount = data.length;
			};
			// 表示部分成形
			var insert = '';
			insert += '<ul>';
			for (var i = 0; i < getCount; i++) {
				var thisItem = $('channel', data).children('item').eq(i);
				var title = thisItem.children("title").text();
				var link = thisItem.children("link").text();
				var date = thisItem.children("pubDate").text();
				date = dateFormat(date);
				insert += '<li>';
				insert += '<span>' + date + '</span>';
				insert += '<a href="' + link + '">' + title + '</a>';
				insert += '</li>';
			};
			insert += '</ul>';
			// 表示部分ID指定
			$('#feed').append(insert);
		}
	});
	// pubDateの変換
	var dateFormat = function(str){
		var dateStr = new Date(str);
		var year = dateStr.getFullYear();
		var month = dateStr.getMonth() + 1;
		var day = dateStr.getDate();
		var hour = dateStr.getHours();
		var minute = dateStr.getMinutes();
		if (month < 10) {
			month = '0' + month;
		}
		if (day < 10) {
			day = '0' + day;
		}
		formatDate = year + '-' + month + '-' + day;
		return formatDate;
	};
};