@extends('layouts.template')

@section('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">

  <style>
    body, html {
      width: 100%;
      height: 100%;
      margin: 0;
      padding: 0;
    }
    #map {
      height: calc(100vh - 56px); /* Mengurangi tinggi navbar */
    }
  </style>
@endsection

@section('content')
  <div id="map"></div>

  <div class="modal fade" tabindex="-1" id="modalInputPoint" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Input Point</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('points.store') }}" method="post" enctype="multipart/form-data">
          @csrf
          <div class="modal-body">
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" class="form-control" id="name" name="name" placeholder="Fill in the name">
            </div>
            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <input type="text" class="form-control" id="description" name="description" placeholder="Fill in the description">
            </div>
            <div class="mb-3">
              <label for="geometry_point" class="form-label">Geometry</label>
              <input type="text" class="form-control" id="geometry_point" name="geometry_point" readonly>
            </div>
            <div class="mb-3">
              <label for="image" class="form-label">Image</label>
              <input class="form-control" type="file" id="formFilePoint" name="image" onchange="document.getElementById('preview-image-point').src = window.URL.createObjectURL(this.files[0])">
            </div>
            <div class="mb-3 text-center">
              <img src="" alt="" id="preview-image-point" class="img-thumbnail" width="400">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" tabindex="-1" id="modalInputPolyline" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Input Polyline</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('polylines.store') }}" method="post" enctype="multipart/form-data">
          @csrf
          <div class="modal-body">
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" class="form-control" id="name" name="name" placeholder="Fill in the name">
            </div>
            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <input type="text" class="form-control" id="description" name="description" placeholder="Fill in the description">
            </div>
            <div class="mb-3">
              <label for="geometry_polyline" class="form-label">Geometry</label>
              <input type="text" class="form-control" id="geometry_polyline" name="geometry_polyline" readonly>
            </div>
            <div class="mb-3">
              <label for="image" class="form-label">Image</label>
              <input class="form-control" type="file" id="formFilePolyline" name="image" onchange="document.getElementById('preview-image-polyline').src = window.URL.createObjectURL(this.files[0])">
            </div>
            <div class="mb-3 text-center">
              <img src="" alt="" id="preview-image-polyline" class="img-thumbnail" width="400">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" tabindex="-1" id="modalInputPolygon" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Input Polygon</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('polygons.store') }}" method="post" enctype="multipart/form-data">
          @csrf
          <div class="modal-body">
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" class="form-control" id="name" name="name" placeholder="Fill in the name">
            </div>
            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <input type="text" class="form-control" id="description" name="description" placeholder="Fill in the description">
            </div>
            <div class="mb-3">
              <label for="geometry_polygon" class="form-label">Geometry</label>
              <input type="text" class="form-control" id="geometry_polygon" name="geometry_polygon" readonly>
            </div>
            <div class="mb-3">
              <label for="image" class="form-label">Image</label>
              <input class="form-control" type="file" id="formFilePolygon" name="image" onchange="document.getElementById('preview-image-polygon').src = window.URL.createObjectURL(this.files[0])">
            </div>
            <div class="mb-3 text-center">
              <img src="" alt="" id="preview-image-polygon" class="img-thumbnail" width="400">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@section('scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

  <script src="https://unpkg.com/@terraformer/wkt"></script>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <script>
    // Koordinat Yogyakarta, Indonesia
    const yogyakarta = [-7.7956, 110.3695];

    // Inisialisasi peta
    const map = L.map('map').setView(yogyakarta, 13);

    // Menambahkan tile layer dari OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    /* Digitize Function */
    var drawnItems = new L.FeatureGroup();
    map.addLayer(drawnItems);

    var drawControl = new L.Control.Draw({
      draw: {
        position: 'topleft',
        polyline: true,
        polygon: true,
        rectangle: true,
        circle: false,
        marker: true,
        circlemarker: false
      },
      edit: false
    });

    map.addControl(drawControl);

    map.on('draw:created', function (e) {
      var type = e.layerType,
        layer = e.layer;

      console.log(type);

      var drawnJSONObject = layer.toGeoJSON();
      var objectGeometry = Terraformer.geojsonToWKT(drawnJSONObject.geometry);

      console.log(drawnJSONObject);
      console.log(objectGeometry);

      function showModal(modalId) {
        var modalElement = document.getElementById(modalId);
        if (!modalElement) {
          console.error('Modal not found:', modalId);
          return;
        }
        var modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
        modalInstance.show();
      }

      function reloadOnHide(modalId) {
        var modalElement = document.getElementById(modalId);
        modalElement.addEventListener('hidden.bs.modal', function () {
          location.reload();
        }, { once: true });
      }

      if (type === 'polyline') {
        $('#geometry_polyline').val(objectGeometry);
        showModal('modalInputPolyline');
        reloadOnHide('modalInputPolyline');
      } else if (type === 'polygon' || type === 'rectangle') {
        $('#geometry_polygon').val(objectGeometry);
        showModal('modalInputPolygon');
        reloadOnHide('modalInputPolygon');
      } else if (type === 'marker') {
        console.log("Create " + type);
        $('#geometry_point').val(objectGeometry);
        showModal('modalInputPoint');
        reloadOnHide('modalInputPoint');
      } else {
        console.log('__undefined__');
      }

      drawnItems.addLayer(layer);
    });

    // Fungsi untuk menyeragamkan isi Popup sesuai dengan format di screenshot
    function getPopupContent(feature) {
      return "Nama: " + feature.properties.name + "<br>" +
             "Deskripsi: " + feature.properties.description + "<br>" +
             "Dibuat: " + feature.properties.created_at + "<br>" + 
             "img: <br>" + "<img src='{{ asset('storage/images') }}/" + 
             feature.properties.image + "' alt='' class='img-thumbnail' width='400'>";
    }

    // GeoJSON Points
    var points = L.geoJSON(null, {
      onEachFeature: function (feature, layer) {
        layer.bindPopup(getPopupContent(feature));
      }
    });
    $.getJSON("{{route('geojson_points')}}", function (data) {
      points.addData(data);
      map.addLayer(points);
    });

    // GeoJSON Polylines
    var polylines = L.geoJSON(null, {
      style: function (feature) {
        return {
          color: 'blue',
          weight: 3
        };
      },
      onEachFeature: function (feature, layer) {
        layer.bindPopup(getPopupContent(feature));
      }
    });
    $.getJSON("{{route('geojson_polyline')}}", function (data) {
      polylines.addData(data);
      map.addLayer(polylines);
    });

    // GeoJSON Polygons
    var polygons = L.geoJSON(null, {
      style: function (feature) {
        return {
          color: 'green',
          weight: 3
        };
      },
      onEachFeature: function (feature, layer) {
        layer.bindPopup(getPopupContent(feature));
      }
    });
    $.getJSON("{{route('geojson_polygon')}}", function (data) {
      polygons.addData(data);
      map.addLayer(polygons);
    });

    // Control Layer
    var baseMaps = {};
    var overlayMaps = {
      "Points": points,
      "Polyline": polylines,
      "Polygon": polygons,
    };

    var controllayer = L.control.layers(baseMaps, overlayMaps);
    controllayer.addTo(map);
  </script>
@endsection