document.addEventListener('DOMContentLoaded', function () {
	var calendarEl = document.getElementById('calendar')
	var calendar = new FullCalendar.Calendar(calendarEl, {
		plugins: ['dayGrid', 'list', 'googleCalendar'],
		locale: 'ja',
		displayEventTime: false,
		googleCalendarApiKey: 'AIzaSyDYfW-p-NVNGT7zFzaX5zC3RfDvlCi0BYM',
		events: 'jobtama.hatori@gmail.com',
		eventClick: function (arg) {
			window.open(arg.event.url, '_blank', 'width=700,height=600')
			arg.jsEvent.preventDefault()
		},
	})
	calendar.render()
})

function initMap() {
	var latlng = new google.maps.LatLng(36.243661, 140.283883)
	var map = new google.maps.Map(document.getElementById('map'), {
		zoom: 15,
		center: latlng,
	})
	var marker = new google.maps.Marker({
		position: latlng,
		map: map,
		icon: new google.maps.MarkerImage(
			'/path-to-your/map-ico.png',
			new google.maps.Size(57, 84),
			new google.maps.Point(0, 0),
			new google.maps.Point(30, 80)
		),
	})
}
