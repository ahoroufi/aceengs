$(document).ready(function () {
	$(".boxer").boxer();
	var script = document.createElement('script');
	let page = window.location.pathname;
	page = page.substring(1, page.length - 1);
	setHeaderImg(page);

});

function setHeaderImg(page) {

	if (page == "projects") {
		document.getElementById("imgHeader").src = "../images/services.jpg";
	} else {
		page = page.substring(page.lastIndexOf("/") + 1, page.length - 3)
		page = (page == "construction") ? "planning" : page;
		document.getElementById("imgHeader").src = "../images/" + page + ".jpg";
	}
}




//});