/*
   Licensed to the Apache Software Foundation (ASF) under one or more
   contributor license agreements.  See the NOTICE file distributed with
   this work for additional information regarding copyright ownership.
   The ASF licenses this file to You under the Apache License, Version 2.0
   (the "License"); you may not use this file except in compliance with
   the License.  You may obtain a copy of the License at

       http://www.apache.org/licenses/LICENSE-2.0

   Unless required by applicable law or agreed to in writing, software
   distributed under the License is distributed on an "AS IS" BASIS,
   WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
   See the License for the specific language governing permissions and
   limitations under the License.
*/
var showControllersOnly = false;
var seriesFilter = "";
var filtersOnlySampleSeries = true;

/*
 * Add header in statistics table to group metrics by category
 * format
 *
 */
function summaryTableHeader(header) {
    var newRow = header.insertRow(-1);
    newRow.className = "tablesorter-no-sort";
    var cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 1;
    cell.innerHTML = "Requests";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 3;
    cell.innerHTML = "Executions";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 7;
    cell.innerHTML = "Response Times (ms)";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 1;
    cell.innerHTML = "Throughput";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 2;
    cell.innerHTML = "Network (KB/sec)";
    newRow.appendChild(cell);
}

/*
 * Populates the table identified by id parameter with the specified data and
 * format
 *
 */
function createTable(table, info, formatter, defaultSorts, seriesIndex, headerCreator) {
    var tableRef = table[0];

    // Create header and populate it with data.titles array
    var header = tableRef.createTHead();

    // Call callback is available
    if(headerCreator) {
        headerCreator(header);
    }

    var newRow = header.insertRow(-1);
    for (var index = 0; index < info.titles.length; index++) {
        var cell = document.createElement('th');
        cell.innerHTML = info.titles[index];
        newRow.appendChild(cell);
    }

    var tBody;

    // Create overall body if defined
    if(info.overall){
        tBody = document.createElement('tbody');
        tBody.className = "tablesorter-no-sort";
        tableRef.appendChild(tBody);
        var newRow = tBody.insertRow(-1);
        var data = info.overall.data;
        for(var index=0;index < data.length; index++){
            var cell = newRow.insertCell(-1);
            cell.innerHTML = formatter ? formatter(index, data[index]): data[index];
        }
    }

    // Create regular body
    tBody = document.createElement('tbody');
    tableRef.appendChild(tBody);

    var regexp;
    if(seriesFilter) {
        regexp = new RegExp(seriesFilter, 'i');
    }
    // Populate body with data.items array
    for(var index=0; index < info.items.length; index++){
        var item = info.items[index];
        if((!regexp || filtersOnlySampleSeries && !info.supportsControllersDiscrimination || regexp.test(item.data[seriesIndex]))
                &&
                (!showControllersOnly || !info.supportsControllersDiscrimination || item.isController)){
            if(item.data.length > 0) {
                var newRow = tBody.insertRow(-1);
                for(var col=0; col < item.data.length; col++){
                    var cell = newRow.insertCell(-1);
                    cell.innerHTML = formatter ? formatter(col, item.data[col]) : item.data[col];
                }
            }
        }
    }

    // Add support of columns sort
    table.tablesorter({sortList : defaultSorts});
}

$(document).ready(function() {

    // Customize table sorter default options
    $.extend( $.tablesorter.defaults, {
        theme: 'blue',
        cssInfoBlock: "tablesorter-no-sort",
        widthFixed: true,
        widgets: ['zebra']
    });

    var data = {"OkPercent": 96.53282497319195, "KoPercent": 3.467175026808054};
    var dataset = [
        {
            "label" : "FAIL",
            "data" : data.KoPercent,
            "color" : "#FF6347"
        },
        {
            "label" : "PASS",
            "data" : data.OkPercent,
            "color" : "#9ACD32"
        }];
    $.plot($("#flot-requests-summary"), dataset, {
        series : {
            pie : {
                show : true,
                radius : 1,
                label : {
                    show : true,
                    radius : 3 / 4,
                    formatter : function(label, series) {
                        return '<div style="font-size:8pt;text-align:center;padding:2px;color:white;">'
                            + label
                            + '<br/>'
                            + Math.round10(series.percent, -2)
                            + '%</div>';
                    },
                    background : {
                        opacity : 0.5,
                        color : '#000'
                    }
                }
            }
        },
        legend : {
            show : true
        }
    });

    // Creates APDEX table
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.059930894793280114, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.011627906976744186, 500, 1500, "Cari Pesanan-0"], "isController": false}, {"data": [0.029069767441860465, 500, 1500, "Cari Pesanan-1"], "isController": false}, {"data": [0.0, 500, 1500, "Checkout-1"], "isController": false}, {"data": [0.037037037037037035, 500, 1500, "Buka Checkout-1"], "isController": false}, {"data": [0.018518518518518517, 500, 1500, "Buka Checkout-0"], "isController": false}, {"data": [0.0, 500, 1500, "Checkout-0"], "isController": false}, {"data": [0.057692307692307696, 500, 1500, "Laporan Omzet-1"], "isController": false}, {"data": [0.026564774381368266, 500, 1500, "Laporan Omzet"], "isController": false}, {"data": [0.13666666666666666, 500, 1500, "Login"], "isController": false}, {"data": [0.0, 500, 1500, "Laporan Omzet-0"], "isController": false}, {"data": [0.28647686832740216, 500, 1500, "Login-0"], "isController": false}, {"data": [0.2900355871886121, 500, 1500, "Login-1"], "isController": false}, {"data": [0.028960817717206135, 500, 1500, "Cari Pesanan"], "isController": false}, {"data": [0.02, 500, 1500, "Checkout"], "isController": false}, {"data": [0.02976190476190476, 500, 1500, "Buka Checkout"], "isController": false}, {"data": [0.33666666666666667, 500, 1500, "Buka Login"], "isController": false}]}, function(index, item){
        switch(index){
            case 0:
                item = item.toFixed(3);
                break;
            case 1:
            case 2:
                item = formatDuration(item);
                break;
        }
        return item;
    }, [[0, 0]], 3);

    // Create statistics table
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 8393, 291, 3.467175026808054, 2270.706541165258, 2, 7787, 2297.0, 3341.0, 3879.2999999999993, 5515.719999999968, 70.09060921124055, 449.5177251659777, 14.334162895632385], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["Cari Pesanan-0", 172, 0, 0.0, 2350.372093023256, 1010, 4149, 2352.5, 2695.2000000000003, 3225.299999999997, 4121.26, 1.9458774549733007, 0.5661923590370169, 0.3750715032186171], "isController": false}, {"data": ["Cari Pesanan-1", 172, 5, 2.9069767441860463, 2118.482558139533, 3, 3371, 2259.0, 2616.3, 2683.0, 3017.680000000005, 2.0306965761511213, 2.332865997638725, 0.33502896251475794], "isController": false}, {"data": ["Checkout-1", 25, 0, 0.0, 2207.2000000000003, 1558, 2751, 2300.0, 2610.4, 2709.9, 2751.0, 0.31592382444744926, 0.3449246442697737, 0.053682368607281414], "isController": false}, {"data": ["Buka Checkout-1", 27, 1, 3.7037037037037037, 2112.9259259259256, 7, 2765, 2278.0, 2746.2, 2761.0, 2765.0, 0.32968643157174954, 0.3838948559758718, 0.053946087110481586], "isController": false}, {"data": ["Buka Checkout-0", 27, 0, 0.0, 2377.1481481481483, 1228, 3985, 2337.0, 3011.7999999999993, 3981.0, 3985.0, 0.3167266883292081, 0.0918631117517332, 0.05474670296315413], "isController": false}, {"data": ["Checkout-0", 25, 0, 0.0, 2392.64, 1558, 3328, 2367.0, 2923.4, 3214.8999999999996, 3328.0, 0.30993528551238503, 0.08989333964568197, 0.10756933639756018], "isController": false}, {"data": ["Laporan Omzet-1", 26, 0, 0.0, 2074.4230769230767, 27, 2694, 2197.5, 2588.9, 2675.1, 2694.0, 0.3182257689436128, 0.34743790007710856, 0.054073519332215464], "isController": false}, {"data": ["Laporan Omzet", 1374, 59, 4.294032023289665, 2218.9272197962146, 2, 6758, 2288.0, 2839.0, 3418.5, 4634.5, 11.96332639680978, 40.50801248737495, 2.006369938006635], "isController": false}, {"data": ["Login", 300, 38, 12.666666666666666, 3378.7933333333344, 2, 7787, 3245.5, 6950.0, 7367.849999999999, 7691.280000000001, 7.523322299127295, 29.06688958427375, 3.417552420315478], "isController": false}, {"data": ["Laporan Omzet-0", 26, 0, 0.0, 2408.8461538461543, 1639, 4064, 2362.5, 2873.5, 3663.249999999998, 4064.0, 0.3032423606251458, 0.0879521299860042, 0.052119780732446934], "isController": false}, {"data": ["Login-0", 281, 0, 0.0, 1877.120996441281, 59, 4425, 1709.0, 3614.8, 3886.3999999999996, 4168.88, 7.547068460774044, 2.793299752571644, 2.450153425724492], "isController": false}, {"data": ["Login-1", 281, 19, 6.761565836298932, 1700.4128113878994, 2, 4159, 1611.0, 3476.6000000000004, 3814.8999999999974, 4096.96, 7.059237300909411, 25.389692744184295, 1.1184125822740292], "isController": false}, {"data": ["Cari Pesanan", 4696, 148, 3.151618398637138, 2301.349659284502, 2, 6959, 2320.0, 3103.9000000000005, 3748.749999999998, 4874.089999999999, 40.20547945205479, 385.10501391267127, 7.775653159781679], "isController": false}, {"data": ["Checkout", 325, 7, 2.1538461538461537, 2439.1292307692315, 3, 6079, 2345.0, 3602.800000000001, 4570.3, 5174.38, 2.88709247579284, 5.3075482199964465, 1.025342911632762], "isController": false}, {"data": ["Buka Checkout", 336, 10, 2.9761904761904763, 2423.1160714285725, 2, 6740, 2347.5, 3561.4000000000005, 4382.049999999997, 5211.38, 2.9215104904833535, 5.2961802853472335, 0.5298753113886739], "isController": false}, {"data": ["Buka Login", 300, 4, 1.3333333333333333, 1516.17, 2, 3598, 1528.5, 3211.5, 3379.3999999999996, 3565.6200000000003, 8.990919171636648, 10.70364244612941, 1.1088800311685199], "isController": false}]}, function(index, item){
        switch(index){
            // Errors pct
            case 3:
                item = item.toFixed(2) + '%';
                break;
            // Mean
            case 4:
            // Mean
            case 7:
            // Median
            case 8:
            // Percentile 1
            case 9:
            // Percentile 2
            case 10:
            // Percentile 3
            case 11:
            // Throughput
            case 12:
            // Kbytes/s
            case 13:
            // Sent Kbytes/s
                item = item.toFixed(2);
                break;
        }
        return item;
    }, [[0, 0]], 0, summaryTableHeader);

    // Create error table
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["400/Bad Request", 4, 1.3745704467353952, 0.04765876325509353], "isController": false}, {"data": ["Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 287, 98.62542955326461, 3.419516263552961], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 8393, 291, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 287, "400/Bad Request", 4, "", "", "", "", "", ""], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": [], "isController": false}, {"data": ["Cari Pesanan-1", 172, 5, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 5, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["Buka Checkout-1", 27, 1, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 1, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["Laporan Omzet", 1374, 59, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 59, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["Login", 300, 38, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 36, "400/Bad Request", 2, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["Login-1", 281, 19, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 19, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["Cari Pesanan", 4696, 148, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 148, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["Checkout", 325, 7, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 5, "400/Bad Request", 2, "", "", "", "", "", ""], "isController": false}, {"data": ["Buka Checkout", 336, 10, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 10, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["Buka Login", 300, 4, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 4, "", "", "", "", "", "", "", ""], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
