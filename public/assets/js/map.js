
var markers = [];
console.log('map3');
function  map_items(items){
    markers=items;
    initMap();
}
var map;
var grouped = {};

function initMap() {
    map = new google.maps.Map(document.getElementById('map'), {
        center: {lat: 40.40781202209257, lng: 49.8476736666489},
        zoom: 17,
        mapId: 'c5f38faef437cfb1',
        mapTypeControl: false,
        fullscreenControl: false,
        streetViewControl: false
    });

    markers.forEach(marker => {
        console.log(marker);
        console.log(marker.title)
        const infowindow = new google.maps.InfoWindow({
            content: marker.title
        });

        const mapMarker = new google.maps.Marker({
            position: {lat: Number(marker.latitude), lng: Number(marker.longitude)},
            map: map,
            title: marker.title,
            icon: {
                url: 'storage/images/' + marker.type.image,
                scaledSize: new google.maps.Size(28, 31)//28 31
            }
        });

        mapMarker.addListener('click', () => {
            infowindow.open(map, mapMarker);
        });

        // addToGroup(marker.title, mapMarker);
    });

    // createGroups();
}

function addToGroup(groupTitle, marker) {
    if (!grouped[groupTitle]) {
        grouped[groupTitle] = [];
    }
    grouped[groupTitle].push(marker);
}

function createGroups() {
    const sidebarMap = document.getElementById('sidebar-map');
    Object.entries(grouped).forEach(([title, value]) => {
        const groupLocations = value.map(marker => marker.getPosition());
        const listItem = document.createElement('li');
        const link = document.createElement('a');
        link.classList.add('location-link');
        link.textContent = title;
        link.addEventListener('click', () => {
            showLocations(title, groupLocations);
        });
        listItem.appendChild(link);
        sidebarMap.appendChild(listItem);
    });
}

function showLocations(groupTitle, locations) {
    hideLocations(groupTitle);
}

function hideLocations(groupTitle) {
    Object.entries(grouped).forEach(([title, value]) => {
        if (title !== groupTitle) {
            value.forEach(marker => {
                marker.setMap(null);
            });
        }
    });
}

