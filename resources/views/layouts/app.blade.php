<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WMS System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>

        body{
            margin:0;
            font-family:Segoe UI;
            background:#f4f6f9;
        }

        .app{
            display:flex;
            height:100vh;
        }

        /* ================= SIDEBAR ================= */

        .sidebar{
            width:240px;
            background:#2f4050;
            color:white;
            padding-top:15px;
        }

        .sidebar h4{
            text-align:center;
            margin-bottom:20px;
            font-weight:bold;
        }

        .menu-item{
            padding:12px 20px;
            cursor:pointer;
        }

        .menu-item:hover{
            background:#1c2733;
        }

        /* ================= CONTENT ================= */

        .content{
            flex:1;
            display:flex;
        }

        /* LIST PANEL */
        .list-panel{
            width:40%;
            background:white;
            border-right:1px solid #ddd;
            overflow:auto;
        }

        /* DETAIL PANEL */
        .detail-panel{
            flex:1;
            background:white;
            padding:20px;
            overflow:auto;
        }

        .header{
            background:white;
            padding:10px 20px;
            border-bottom:1px solid #ddd;
            font-weight:bold;
        }

        /* PANEL ANIMATION */

        #detailPanel{
            width:0;
            opacity:0;
            transition:all .3s ease;
            padding:0;
            overflow:hidden;
        }

        #detailPanel.show{
            width:60%;
            opacity:1;
            padding:20px;
        }

        #listPanel.full{
            width:100%;
        }

        /* ================= WMS GRID STYLE ================= */

        .grid-wrapper{
            overflow:auto;
            max-height:75vh;
            background:white;
        }

        .wms-table{
            border-collapse:collapse;
            width:100%;
            min-width:1000px;
            font-size:13px;
            white-space:nowrap;
        }

        .wms-table th{
            background:linear-gradient(#f8f9fa,#e9ecef);
            border:1px solid #ddd;
            padding:6px 10px;
            text-align:left;
            font-weight:600;
        }

        .wms-table td{
            border:1px solid #eee;
            padding:6px 10px;
        }

        .wms-table tbody tr:hover{
            background:#e8f4ff;
            cursor:pointer;
        }

    </style>
</head>
<body>

<div class="app">

    {{-- SIDEBAR --}}
    <div class="sidebar">

        <h4>WMS</h4>

        <div class="menu-item" onclick="loadModule('supplier')">Supplier</div>
        <div class="menu-item" onclick="loadModule('customer')">Customer</div>
        <div class="menu-item" onclick="loadModule('sku')">SKU</div>
        <div class="menu-item" onclick="loadModule('location')">Location</div>

        <hr>

        <div class="menu-item" onclick="loadModule('inbound')">Inbound</div>
        <div class="menu-item" onclick="loadModule('inventory')">Inventory</div>
        <div class="menu-item" onclick="loadModule('outbound')">Outbound</div>

    </div>

    {{-- MAIN CONTENT --}}
    <div class="content">

        {{-- LIST PANEL --}}
        <div class="list-panel" id="listPanel">

            <div class="header">
                List Data
            </div>

            <div id="list-container" class="p-2">
                Pilih module di kiri
            </div>

        </div>

        {{-- DETAIL PANEL --}}
        <div class="detail-panel" id="detailPanel">

            <div class="header d-flex justify-content-between">
                Detail
                <button class="btn btn-sm btn-danger" onclick="closeDetail()">X</button>
            </div>

            <div id="detail-container"></div>

        </div>

    </div>

</div>

<script>

function loadModule(moduleName)
{
    $("#detailPanel").removeClass("show");
    $("#listPanel").addClass("full");

    $('#list-container').html("Loading...");

    $.get("/module/"+moduleName,function(res){
        $('#list-container').html(res);
        $('#detail-container').html("");
    });
}

function loadDetail(url)
{
    $("#detailPanel").addClass("show");
    $("#listPanel").removeClass("full");

    $('#detail-container').html("Loading...");

    $.get(url,function(res){
        $('#detail-container').html(res);
    });
}

function closeDetail()
{
    $("#detailPanel").removeClass("show");
    $("#listPanel").addClass("full");
}

</script>

</body>
</html>