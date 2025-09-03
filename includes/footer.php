<?php require_once("config.php") ?>
	<footer>
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
						<p>Call us at <span class="phone">+44(0)782 748 1095</span></p>
						<p>All contents &copy; 2015<a href="http://aceengineering.co.uk"> AceEngineering</a>. All rights reserved.</p>
						<p>Powerd by Arash &amp Associates
					</div>
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
						<nav class="navbar navbar-default" role="navigation">
							<ul class="nav navbar-nav navbar-right">
								<li><a href="<?php echo ROOT_PATH; ?>index.php">HOME</a></li>
								<li><a href="<?php echo ROOT_PATH; ?>services">SERVICES</a></li>
								<li><a href="<?php echo ROOT_PATH; ?>projects">PROJECTS</a></li>
								<li><a href="<?php echo ROOT_PATH; ?>team">TEAM</a></li>
								<li><a href="<?php echo ROOT_PATH; ?>contact">CONTACT</a></li>
							</ul>
						</nav>
					</div>
				</div>
			</div>
	</footer>		
	<script src="<?php echo ROOT_PATH.'javascripts/jquery-1.11.2.min.js'; ?>"></script>
	<script src="<?php echo ROOT_PATH.'javascripts/jquery.easing.js'; ?>"></script>
	<script src="<?php echo ROOT_PATH.'javascripts/bootstrap.min.js'; ?>"></script>
	<script src="<?php echo ROOT_PATH.'javascripts/slideshow.js'; ?>"></script>
	<script>
	function initMap() {
	var locations = [
		['<h4 id="firstHeading" class="firstHeading">Planning Permission</h4><p>Loft Conversion</p>', 51.513514, -0.199179, 4, ''],
		['<h4 id="firstHeading" class="firstHeading"> Structural Design </h4><p>Rear Extension (3-Bed House)</p>', 51.604435, -0.474348, 5, ''],
		['<strong> Planning Permission </strong> <p> 4-bedroom House', 51.560452, -0.326778, 6, ''],
		
		['<h4 id="firstHeading" class="firstHeading">	Structural Design 	</h4><p>	Loft Conversion & 2-story Extension (5-Bed House)	</p>',	51.33421,-0.19376	,	5	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission 	</h4><p>	Loft Conversion, Side Extension (4-bed House)	</p>',	51.60438,-0.47418	,	6	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission, Structural Design & Construction	</h4><p>	Garage Conversion (4-bed House)	</p>',	51.42387,-0.41789	,	7	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Drawing	</h4><p>	Shop and flats above	</p>',	51.46964,-0.35790	,	8	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	5-bed House	</p>',	51.40328,0.03053	,	9	,''],
['<h4 id="firstHeading" class="firstHeading">	Structural Design	</h4><p>	Loft conversion (3-bed House)	</p>',	51.64807,-0.07110	,	10	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Design	</h4><p>	New Build (4-bed House)	</p>',	51.40328,0.03053	,	11	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Drawing	</h4><p>	3-bed Flat	</p>',	51.46818,-0.36305	,	12	,''],
['<h4 id="firstHeading" class="firstHeading">	Structural Design	</h4><p>	2-story side and rear extension	</p>',	51.40489,-0.36214	,	13	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Front Porch to accommodate a bathroom (3-bed House)	</p>',	51.51090,-0.24620	,	14	,''],
['<h4 id="firstHeading" class="firstHeading">	Structural Design	</h4><p>	Side and Rear Extension (2-bed Maisonette)	</p>',	51.53403,-0.23184	,	15	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Loft conversion (3-bed House)	</p>',	51.49733,0.08588	,	16	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission & Structural Design 	</h4><p>	2 Story Side Extension (3-bed House)	</p>',	51.52502,-0.39546	,	17	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission, Structural Design & Construction	</h4><p>	6m Rear Extension & Loft Conversion	</p>',	51.53285,-0.28920	,	18	,''],
['<h4 id="firstHeading" class="firstHeading">	Lease Plan	</h4><p>	120 sqm land	</p>',	51.51746,0.04558	,	19	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Drawings	</h4><p>	5-bed House	</p>',	51.52586,-0.18596	,	20	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Loft Conversion (3-bed House)	</p>',	51.49733,0.08588	,	21	,''],
['<h4 id="firstHeading" class="firstHeading">	Building Control Drawings	</h4><p>	Rear Extension (3-bed House)	</p>',	51.47715,-0.33204	,	22	,''],
['<strong>	Architectural Design & Renovation	</strong> <p>	Shop & flats above	</p>',	51.46946,-0.36051	,	23	,''],
['<strong>	Structural design	</strong> <p>	Load bearing wall (Shops)	</p>',	51.46946,-0.36051	,	24	,''],
['<strong>	Planning permission	</strong> <p>	Extension & Loft Conversion	</p>',	51.55378,-0.37739	,	25	,''],
['<strong>	Interior Design	</strong> <p>	2-bed maisonette	</p>',	51.49742,-0.30537	,	26	,''],
['<strong>	Planning Permission	</strong> <p>	Rear Extension (3-bed House)	</p>',	51.51673,-0.43602	,	27	,''],
['<strong>	Planning Permission	</strong> <p>	Change of Use (A1 to A3)	</p>',	51.577256,-0.397751	,	28	,''],
['<strong>	Interior Renovation	</strong> <p>	2-bed flat	</p>',	51.60494,-0.37965	,	29	,''],
['<strong>	Planning Permission	</strong> <p>	2-story side Extension (5-bed House)	</p>',	51.52774,-0.74544	,	30	,''],
['<strong>	Architecturl & Structural Design, Construction	</strong> <p>	2-story Extension & Loft Conversion (5-bed House)	</p>',	51.50239,-0.38634	,	31	,''],
['<strong>	Structural Report	</strong> <p>	2-bed flat	</p>',	51.49921,-0.06848	,	32	,''],
['<strong>	Renovation	</strong> <p>	4-bed flat	</p>',	51.48440,0.03103	,	33	,''],
['<strong>	Architectural Design	</strong> <p>	8-bed House	</p>',	51.52404,-0.15114	,	34	,''],
['<strong>	Interior Design and Renovation	</strong> <p>	Restaurant	</p>',	51.52045,-0.04500	,	35	,''],
['<strong>	Planning Permission	</strong> <p>	Change of Use (A1 to A3)	</p>',	51.57839,-0.24011	,	36	,''],
['<strong>	Interior Design & Full Renovation	</strong> <p>	3 stories Show room (360sqm)	</p>',	51.48667,-0.17134	,	37	,''],
['<strong>	Interior Design & 3D Modelling	</strong> <p>	Restaurant (120sqm)	</p>',	51.49806,-0.16557	,	38	,''],
['<strong>	Interior Renovation	</strong> <p>	3-bed House	</p>',	51.52245,-0.26729	,	39	,''],
['<strong>	Planning Permission, Construction	</strong> <p>	House Conversion to 2 flats	</p>',	51.54871,-0.35981	,	40	,''],
['<strong>	Planning Permission	</strong> <p>	6m Rear Extension	</p>',	51.43737,-0.95646	,	41	,''],
['<strong>	Planning Permission & Strcutural Design	</strong> <p>	Side & Rear Extension	</p>',	51.28789,-0.31870	,	42	,''],
['<strong>	Planning Permission	</strong> <p>	Loft Conversion and Rear Extension	</p>',	51.53301,-0.35994	,	43	,''],
['<strong>	Planning Permission	</strong> <p>	Change of Use (A1 to Sui Generis)	</p>',	51.57279,-0.41309	,	44	,''],
['<strong>	Planning Permission	</strong> <p>	Drop Kerb	</p>',	51.49651,-0.31452	,	45	,''],
['<strong>	Structural Design	</strong> <p>	Interrior Full Renovation (4-bed flat)	</p>',	51.51681,-0.18756	,	46	,''],
['<strong>	Planning Permission	</strong> <p>	Rear Extension (3-bed House)	</p>',	51.60036,-0.27591	,	47	,''],
['<strong>	Planning Permission & Structural Design	</strong> <p>	Rear Extension (3-bed House)	</p>',	51.58468,-0.25175	,	48	,''],
['<strong>	Full Interior Design & Renovation	</strong> <p>	4-bed Flat	</p>',	51.50130,-0.17093	,	49	,''],
['<strong>	Renovation and Structural Design	</strong> <p>	Supermarket (shop)	</p>',	51.57920,-0.26307	,	50	,''],
['<strong>	Planning Permission & Constrcution	</strong> <p>	Rear Extension (3-bed House)	</p>',	51.55436,-0.33288	,	51	,''],
['<strong>	Architectural Design	</strong> <p>	450 sqm Warehouse	</p>',	51.50927,-0.35084	,	52	,''],
['<strong>	Architectural Design	</strong> <p>	Outbuilding (Studio Flat)	</p>',	51.53797,-0.10364	,	53	,''],
['<strong>	Planning Permission	</strong> <p>	Conversion of a House to 9 flats	</p>',	51.44363,0.20886	,	54	,''],
['<strong>	Planning Permission	</strong> <p>	Change of Use (Shop)	</p>',	51.49205,-0.27660	,	55	,''],
['<strong>	Architectural Drawing	</strong> <p>	2-bed Flat	</p>',	51.59356,-0.25447	,	56	,''],
['<strong>	Structural Design	</strong> <p>	Interior Wall Removal	</p>',	51.54889,-0.21253	,	57	,''],
['<strong>	Planning Permission	</strong> <p>	Garage Conversion and En-suite	</p>',	51.60455,-0.23683	,	58	,''],
['<strong>	Architectural Design	</strong> <p>	Side, Rear Extension & Loft Conversion	</p>',	51.62553,0.00055	,	59	,''],
['<strong>	Planning Permission	</strong> <p>	Loft Conversion	</p>',	52.05388,-0.77351	,	60	,''],
['<strong>		</strong> <p>		</p>',		,	61	,''],
['<strong>	Architectural Design	</strong> <p>	3-bed House	</p>',	51.60285,-0.27233	,	62	,''],
['<strong>	Renovation	</strong> <p>	Full Interior Renovation of a 2 bed flat	</p>',	51.55521,-0.28826	,	63	,''],
['<strong>	Planning Permission	</strong> <p>	House Conversion to 2 flats	</p>',	51.51203,-0.36800	,	64	,''],
['<strong>	Structural Design	</strong> <p>	2 bed flat (wall removal)	</p>',	51.47115,-0.06977	,	65	,''],
['<strong>	Interior Design and 3d Modelling	</strong> <p>	3 bed Flat	</p>',	51.49396,-0.15395	,	66	,''],
['<strong>	Renovation and Interior Design	</strong> <p>	Full Interior Renovation of a 4 beds House	</p>',	51.48302,-0.34470	,	67	,''],
['<strong>	Architectural Design	</strong> <p>	Drop Kerb	</p>',	51.54155,-0.28171	,	68	,''],
['<h4 id="firstHeading" class="firstHeading">	Structural Calculation	</h4><p>	Interior alteration for an Industrial Unit	</p>',	51.52648,-0.26868	,	69	,''],
['<h4 id="firstHeading" class="firstHeading">	Schedule of work	</h4><p>	Construction details for balcony installation	</p>',	51.55145,-0.17228	,	70	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Rear Extension (3-bed House)	</p>',	51.52822,-0.40153	,	71	,''],
['<h4 id="firstHeading" class="firstHeading">	Structural Design	</h4><p>	Rear, Side Extension, Loft conversion (7-bed House)	</p>',	51.54369,-0.22988	,	72	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Drawing	</h4><p>	2-bed House	</p>',	51.43859,-0.12381	,	73	,''],
['<h4 id="firstHeading" class="firstHeading">	3D Design	</h4><p>	Landscape Design (120 sqm)	</p>',	51.49451,-0.09155	,	74	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Garage Conversion (3-bed House)	</p>',	51.55598,-0.31440	,	75	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Side Extension (3-bed House)	</p>',	51.49723,-0.32344	,	76	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Rear Extension (3-bed House)	</p>',	51.46354,-0.38695	,	77	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Loft Conversion & 6 meter Rear Extension (4-bed House)	</p>',	51.40029,-0.12198	,	78	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Rear Extension (3-bed House)	</p>',	51.40029,-0.12198	,	79	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Rear & Side Extension (4-bed House)	</p>',	51.41572,-0.13100	,	80	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Drawing	</h4><p>	2-bed House	</p>',	51.39738,-0.07302	,	81	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural & Structural Design	</h4><p>	3-bed House	</p>',	51.42657,-0.15426	,	82	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Drawing	</h4><p>	6 meter Rear Extension	</p>',	51.54851,-0.35882	,	83	,''],
['<h4 id="firstHeading" class="firstHeading">	Building Control Drawings	</h4><p>	5-bed House	</p>',	51.40838,0.03068	,	84	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	53.75063,-2.48684	,	85	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Drawing	</h4><p>	3 Stories building	</p>',	51.51191,-0.14431	,	86	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	54.604780,-5.952460	,	87	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.40389,0.01658	,	88	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.47911,-3.17800	,	89	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.66598,-0.03669	,	90	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.434200,-0.107940	,	91	,''],
['<h4 id="firstHeading" class="firstHeading">	3D Modelling, Animation	</h4><p>	3-Bed House	</p>',	51.51344,-0.19938	,	92	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design & Renovation	</h4><p>	Full interior Design and Renovation	</p>',	51.54654,-0.35878	,	93	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Drawing 	</h4><p>	Spa and Beaty Saloon	</p>',	51.51545,-0.17804	,	94	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Drawing	</h4><p>	5-bed House	</p>',	51.52305,-0.31027	,	95	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.88941,0.90273	,	96	,''],
['<h4 id="firstHeading" class="firstHeading">	Structural Calculation	</h4><p>	Design of a new Mezz Floor for an Industrial Unit	</p>',	51.52643,-0.26704	,	97	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.43207,-0.54592	,	98	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.86489,-2.24148	,	100	,''],
['<h4 id="firstHeading" class="firstHeading">	Structural Design 	</h4><p>	Interior Wall Removal	</p>',	51.54102,-0.05662	,	101	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission & Renovation	</h4><p>	Full Renovation and HMO License (6 beds House)	</p>',	51.38226,-0.10276	,	102	,''],
['<h4 id="firstHeading" class="firstHeading">	Structural Design	</h4><p>	House conversion to 2 flats	</p>',	51.45559,-0.12438	,	103	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Drawing	</h4><p>	2-bed flat	</p>',	51.56793,-0.11476	,	104	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	54.57014,-1.23839	,	105	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	54.97086,-1.61527	,	106	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.46536,-0.11433	,	107	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	52.23798,-0.89548	,	108	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Design	</h4><p>	Dessert Shop	</p>',	51.48047,-0.33206	,	109	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	52.62662,1.29590	,	110	,''],
['<h4 id="firstHeading" class="firstHeading">	Renovation	</h4><p>	Full interior Renovation of 8-Bed Detached House	</p>',	51.38248,-0.65499	,	111	,''],
['<h4 id="firstHeading" class="firstHeading">	Renovation	</h4><p>	Conversion to Flats and Full Interior Renovation 	</p>',	51.57512,-0.37085	,	112	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Design 	</h4><p>	3 Bed House	</p>',	51.43491,-0.11928	,	113	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	52.41244,-1.82773	,	114	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design & Construction	</h4><p>	Design & Build a 50 Sqm Stand in Decorex Exhibition	</p>',	51.47766,-0.31236	,	115	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.62096,-3.94221	,	116	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.55900,-1.77960	,	117	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.42990,-0.16641	,	118	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.45701,-0.19471	,	119	,''],
['<h4 id="firstHeading" class="firstHeading">	Structural Design 	</h4><p>	Wall Removal in an Industrial Warehouse	</p>',	51.53135,-0.27899	,	120	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.67104,-0.39699	,	121	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	52.51950,-1.99119	,	122	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Design	</h4><p>	Dentist Surgery	</p>',	51.501400,-0.257760	,	123	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	52.58552,-2.12301	,	124	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Drawing	</h4><p>	Conversion of a house to 2 flats	</p>',	51.55605,-0.34913	,	125	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.59143,-0.10404	,	126	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	4 bed flat	</p>',	51.62070,-0.18261	,	127	,''],
['<h4 id="firstHeading" class="firstHeading">	Interior Design	</h4><p>	Dessert Shop	</p>',	51.48905,0.06744	,	128	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Design	</h4><p>	4-bed listed detached house	</p>',	51.53812,-0.14551	,	129	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Design	</h4><p>	Interior design of a Restaurant	</p>',	51.51975,-0.14281	,	130	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Outbuilding in Conservation Area (5-bed House)	</p>',	51.57918,-0.15279	,	131	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Report	</h4><p>	Side & Rear Extension (4-bed House)	</p>',	51.61176,-0.35910	,	132	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Conversion of a house to 2 flats	</p>',	51.58769,-0.33409	,	133	,''],
['<h4 id="firstHeading" class="firstHeading">	Architectural Design	</h4><p>	Petrol Station 	</p>',	51.55330,-0.34072	,	134	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Drop Kerb application	</p>',	51.48800,-0.29236	,	135	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Rear Extension, Loft Conversion (4-bed House)	</p>',	51.517830,-0.297050	,	136	,''],
['<h4 id="firstHeading" class="firstHeading">	Planning Permission	</h4><p>	Rear Extension & Loft Conversion (5-bed House)	</p>',	51.60627,-0.37351	,	137	,''],	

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
	</script>
	<script  async defer
src="https://maps.googleapis.com/maps/api/js?key=<?php echo API_KEY; ?>&callback=initMap">
	</script>
	 	<?php if($navigation === "Home") echo "<script src=".ROOT_PATH."javascripts/main.js></script>";
		      else if ($navigation ==="projects") echo "<script src=".ROOT_PATH."javascripts/projects.js></script>";

		      else echo "";
		?>
		
		<!--Start of Tawk.to Script-->
	<script type="text/javascript">
	
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/56b01ab97c11f1ac7060c2cc/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
function toggleChat() {
				Tawk_API.toggle(); return false;
			}
			Tawk_API.onStatusChange = function (status){if(status === 'online'){document.getElementById('status').innerHTML = '<a href="#" onclick="toggleChat()">Online - Click to chat</a>';}else if(status === 'away'){document.getElementById('status').innerHTML = 'We are currently away';}else if(status === 'offline'){document.getElementById('status').innerHTML = 'Live chat is Offline';}};
			var chat  = $("#chat");
       		setInterval(function(){
        		chat.toggleClass("blink");
       		},1000);
      		chat.on( "click", function() {
        	toggleChat();
     	});
</script>
<!--End of Tawk.to Script-->

	</body>
</html>