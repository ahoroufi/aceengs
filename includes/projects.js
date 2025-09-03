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

function initMap() {
	var locations = [
		['dool', 51.513514, -0.199179, 4, '/images/homeIcon1.png'],
		['Planning Permission and Strcutural Design of Loft Conversion & Side Extension', 51.604435, -0.474348, 5, ''],
		['Structural Design of a 4 bedroom House', 51.560452, -0.326778, 6, '']

	];
	let icon = {
		url: "../svgIcon/homeIcon.svg",
		size: new google.maps.Size(24, 24)
	}


	//create a map and zoom in
	var map = new google.maps.Map(document.getElementById('map'), {
		zoom: 12,
		center: new google.maps.LatLng(51.507328, -0.127745), // a random pint on london
		mapTypeId: google.maps.MapTypeId.ROADMAP
	});
	//create infowindow: this is for loaction informations
	var infowindow = new google.maps.InfoWindow();
	var marker, i;

	for (i = 0; i < locations.length; i++) {
		marker = new google.maps.Marker({
			position: new google.maps.LatLng(locations[i][1], locations[i][2]),
			map: map,
			icon: icon
		});

		google.maps.event.addListener(marker, 'click', (function (marker, i) {
			return function () {
				infowindow.setContent(locations[i][0]);
				infowindow.open(map, marker);
			}
		})(marker, i));
	}
}


//});