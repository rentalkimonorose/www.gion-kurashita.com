/*

Google Maps API
http://snazzymaps.com/

*/

function initialize() {
	var latlng = new google.maps.LatLng(35.002468,135.775665); /*表示したい場所の経度、緯度*/
	var myOptions = {
		zoom: 16, /*拡大比率*/
		center: new google.maps.LatLng(35.002968,135.775665), /*表示枠内の中心点*/
		mapTypeId: google.maps.MapTypeId.ROADMAP, /*表示タイプの指定*/
		mapTypeControl: false, /*航空写真切替*/
		scrollwheel: false /*マウスホイール*/
	};
	var map = new google.maps.Map(document.getElementById('gmap-kurashita'), myOptions); /*マップのID取得*/

	/*スタイルのカスタマイズ*/

	/*アイコンの取得*/
	var icon = new google.maps.MarkerImage('shared/img/ico_gmap.png',
		new google.maps.Size(50,63), /*アイコンのサイズ*/
		new google.maps.Point(0,0) /*アイコンの位置*/
);
	/*マーカーの設置*/
	var markerOptions = {
		position: latlng, /*表示場所と同じ位置に設置*/
		map: map,
		icon: icon,
		title: '祇園くらした' /*マーカーのtitle*/
};
	var marker = new google.maps.Marker(markerOptions);
}