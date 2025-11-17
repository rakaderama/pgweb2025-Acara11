<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- leaflet css link  -->
    <link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"
    />

    <title>Web-GIS with Geoserver and Leaflet</title>

    <style>
      body {
        margin: 0;
        padding: 0;
      }
      #map {
        width: 100%;
        height: 100vh;
      }

      /* ================================
         LEGEND STYLE (DIPERBESAR)
         ================================ */
      .legend {
        position: absolute;
        bottom: 20px;
        left: 20px;
        background: white;
        padding: 15px 20px;
        line-height: 28px;
        color: #333;
        border-radius: 8px;
        font-size: 16px;
        width: 220px;
        box-shadow: 0px 0px 10px rgba(0,0,0,0.3);
      }
      .legend i {
        width: 20px;
        height: 20px;
        float: left;
        margin-right: 12px;
        opacity: 0.95;
        border: 1px solid #333;
      }
    </style>
  </head>

  <body>
    <div id="map"></div>

    <!-- leaflet js link  -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

    <script>
      // ===============================
      // MAP DASAR
      // ===============================
      var map = L.map("map").setView([-7.965052842961391, 110.60078821877613], 11);

      var osm = L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: "© OpenStreetMap contributors",
      }).addTo(map);

      // ===============================
      // LAYER WMS DARI GEOSERVER
      // ===============================
      var desa = L.tileLayer.wms("http://localhost:8080/geoserver/pgweb/wms", {
        layers: "pgweb:Export_Output",
        format: "image/png",
        transparent: true
      }).addTo(map);

      var jalan = L.tileLayer.wms("http://localhost:8080/geoserver/pgweb/wms", {
        layers: "pgweb:Jalan_Gunungkidul",
        format: "image/png",
        transparent: true
      }).addTo(map);

      var kecamatan = L.tileLayer.wms("http://localhost:8080/geoserver/pgweb/wms", {
        layers: "pgweb:data_kecamatan_view1",
        format: "image/png",
        transparent: true
      }).addTo(map);

      // ===============================
      // LAYER CONTROL
      // ===============================
      var overlayLayers = {
        "Administrasi Desa": desa,
        "Jalan": jalan,
        "Data Kecamatan": kecamatan
      };

      L.control.layers(null, overlayLayers).addTo(map);

      // ===============================
      // LEGEND DI SEBELAH KIRI
      // ===============================
      var legend = L.control({ position: "bottomleft" });

      legend.onAdd = function () {
        var div = L.DomUtil.create("div", "legend");

        // ===============================
        // DAFTAR KECAMATAN GUNUNGKIDUL
        // ===============================
        var labels = [
          {name: "Wonosari", color: "#f04c4c"},
          {name: "Playen", color: "#e89c6c"},
          {name: "Patuk", color: "#885cc1"},
          {name: "Karangmojo", color: "#3b8dd6"},
          {name: "Semin", color: "#22aa7a"},
          {name: "Ponjong", color: "#d65cb3"},
          {name: "Girisubo", color: "#7dd36a"},
          {name: "Tepus", color: "#4f4fc6"},
          {name: "Tanjungsari", color: "#c583d2"},
          {name: "Paliyan", color: "#3bbfc4"},
          {name: "Panggang", color: "#22d46e"},
          {name: "Saptosari", color: "#ffa600"},
          {name: "Purwosari", color: "#ff595e"},
          {name: "Rongkop", color: "#6c5efb"},
          {name: "Semanu", color: "#5fdc34"},
          {name: "Nglipar", color: "#0e9f6e"}
        ];

        div.innerHTML += "<b>Legenda Kecamatan</b><br><br>";

        labels.forEach(function(item) {
          div.innerHTML +=
            '<i style="background:' + item.color + '"></i>' +
            '<span>' + item.name + '</span><br>';
        });

        return div;
      };

      legend.addTo(map);
    </script>
  </body>
</html>
