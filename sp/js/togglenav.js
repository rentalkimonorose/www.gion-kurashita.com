// Slidebars
//
$(function(){
	$("#btn--nav--global,#nav--close").on("click",function() {
		$(this).toggleClass("active");//開いた時、ボタンにクラスを追加
		$("#nav--global").slideToggle("normal");//”slow”、”normal”、”fast”
	});
});