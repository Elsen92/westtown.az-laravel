<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Map</title>
    {{--    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">--}}
    <style>

        html {
            box-sizing: border-box;
            font-size: 100%;
        }
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            text-decoration: none;
            list-style-type: none;
            font-family: 'Poppins', sans-serif;
        }
        body {
            margin: 0;
            padding: 0;
        }
        #map {
            height: 100vh;
        }
        .map-jugaad {
            position: relative;
        }
        .sidebar {
            position: absolute;
            z-index: 2;
            top: 50px;
            left: 50px;
            height: auto;
            border-radius: 25px;
            width: 23%;
            background-color: #fff;
            padding: 15px;

        }
        .sidebar ul{
            width: 100%;
        }
        .sidebar ul .img-p{
            display: flex;
            margin-bottom: 15px;
        }
        .sidebar ul li{
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .sidebar ul .img-p img{
            width: 25px;
            height: 25px;
            margin-right: 15px;
        }
        .sidebar ul .img-p p{
            font-weight: 700;
            cursor: pointer;
        }
        .sidebar ul li .span{
            font-weight: 500;
            cursor: pointer;
        }
        .sidebar ul li:nth-child(4){
            justify-content: center;
        }
        .sidebar ul li:nth-child(4) a{
            background: #24ebc6;
            color: black;
            padding: 15px 90px;
            border-radius: 17px;
            font-weight: 600;
            transition: 0.5s;
        }
        .sidebar ul li:nth-child(4) a:hover{
            background: #309784;
            transition: 0.5s;
        }

        /*.group-count {*/
        /*    margin-left: 5px;*/
        /*    padding: 5px;*/
        /*    border-radius: 25px;*/
        /*    font-weight: bold;*/
        /*    font-size: 18px;*/
        /*}*/

    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
</head>
<body>
<div class="map-jugaad">
    <div class="sidebar">
        <ul id="sidebar-map" style="overflow: auto">

        <?php

                $types = $markers->groupBy(function ($item) {
     return $item->type->title;
 })->map(function ($group) {
     $title = $group->first()->type->title;
     $image = $group->first()->type->image;
     $firstItemId = $group->first()->infrastructures_type_id; // Get the ID of the first item in the group

     return [
         'title' => $title,
         'image' => $image,
         'id' => $firstItemId,
         'count' => $group->count()
     ];
 });
            ?>

                        @foreach($types as $type)
                            <li data-type="map-type-{{$type['id']}}" class="type-item" id="map-type-{{$type['id']}}">
                                <div class="img-p">
                                    <img class="img" src="{{asset('storage/'.$type['image'])}}" alt="">
                                    <p class="p">{{$type['title']}}</p>
                                </div>
                                <span class="span">{{$type['count']}}</span>
                            </li>
                        @endforeach
            <li>
                <a class="type-all" href="#">All Location</a>
            </li>
        </ul>
    </div>
    <div id="map"></div>
</div>
<script src="https://code.jquery.com/jquery-3.7.0.js" integrity="sha256-JlqSTELeR4TLqP0OG9dxM7yDPqX1ox/HfgiSLBj8+kM=" crossorigin="anonymous"></script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBU_fUP64qjD4PCIW98-tKkVAkbYLj30pc&callback=initMap" async defer></script>
<script>
    var markers = @json($markers);
{{--    var activeTypes = @json($types);--}}
    var map;
    var grouped = {};
    var activeType = null;
    const mapMarkers = [];

    function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
            center: {lat: 40.40781202209257, lng: 49.8476736666489},
            zoom: 17,
            mapId: '5a3d4861d2d397c2',
            mapTypeControl: false,
            fullscreenControl: false,
            streetViewControl: false,
        });

        markers.forEach(marker => {
            addMarkerToMap(marker);
        });
    }


    function addMarkerToMap(marker){
        console.log('{{asset('storage')}}'+'/' + marker.type.image );
        const infowindow = new google.maps.InfoWindow({
            content: marker.title,
        });

        const mapMarker = new google.maps.Marker({
            position: {lat: Number(40.410000), lng: Number(49.850000)},
            map: map,
            title: marker.title,
            icon: {
                url: '{{asset('storage')}}'+'/' + marker.type.image,
                scaledSize: new google.maps.Size(28, 31),
            },
        });

        mapMarker.addListener('click', () => {
            infowindow.open(map, mapMarker);
        });

        mapMarkers.push(mapMarker);

        addToGroup(marker.id, mapMarker);
        console.log(mapMarkers)
    }

    function addToGroup(groupTitle, marker) {
        if (!grouped[groupTitle]) {
            grouped[groupTitle] = [];
        }

        // Düzeltme: Eğer marker bir nesne dizisi ise, her bir nesneyi gruplara ekleyin
        if (Array.isArray(marker)) {
            marker.forEach(m => {
                grouped[groupTitle].push(m);
                marker.setMap(null);
            });
        } else {
            grouped[groupTitle].push(marker);
            marker.setMap(map);
        }
    }

    function clearMarkers(){
        mapMarkers.forEach(mapMarker => {
            mapMarker.setMap(null)
        });        }

    $('.type-item').on('click',function(){
        const type = $(this).attr('data-type').replace('map-type-','');
        clearMarkers();
        console.log(type);
        markers.forEach(function(marker){
            console.log(markers)
            if(marker.type.id == type){
                addMarkerToMap(marker)
            }
        });
    });

    $('.type-all').on('click', function() {
        // activeType'ı sıfırla
        activeType = null;

        clearMarkers();

        // Tüm gruplardaki marker'ları haritaya ekle
        Object.values(grouped).forEach(markers => {
            markers.forEach(marker => {
                marker.setMap(map);
            });
        });
    });



</script>



</body>
</html>
