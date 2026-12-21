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

    var data = {"OkPercent": 96.96898219129615, "KoPercent": 3.0310178087038566};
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
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.0539568345323741, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.0, 500, 1500, "Cari Pesanan-0"], "isController": false}, {"data": [0.025510204081632654, 500, 1500, "Cari Pesanan-1"], "isController": false}, {"data": [0.02184959349593496, 500, 1500, "Cari Pesanan"], "isController": false}, {"data": [0.016901408450704224, 500, 1500, "Checkout"], "isController": false}, {"data": [0.0, 500, 1500, "Laporan Omzet-1"], "isController": false}, {"data": [0.021337126600284494, 500, 1500, "Laporan Omzet"], "isController": false}, {"data": [0.12666666666666668, 500, 1500, "Login"], "isController": false}, {"data": [0.036684782608695655, 500, 1500, "Buka Checkout"], "isController": false}, {"data": [0.0, 500, 1500, "Laporan Omzet-0"], "isController": false}, {"data": [0.3433333333333333, 500, 1500, "Buka Login"], "isController": false}, {"data": [0.26288659793814434, 500, 1500, "Login-0"], "isController": false}, {"data": [0.2766323024054983, 500, 1500, "Login-1"], "isController": false}]}, function(index, item){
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
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 8479, 257, 3.0310178087038566, 2100.398513975704, 1, 7177, 2032.0, 2988.0, 3348.0, 5441.8000000000575, 70.44640705876489, 477.9216598919085, 14.309580592446888], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["Cari Pesanan-0", 98, 0, 0.0, 2161.3979591836737, 1538, 3393, 2019.0, 2692.0000000000023, 3212.5, 3393.0, 1.136310931774964, 0.32957455736051205, 0.21952387629864106], "isController": false}, {"data": ["Cari Pesanan-1", 98, 1, 1.0204081632653061, 2030.2142857142856, 4, 3294, 2020.0, 2536.0000000000005, 2636.65, 3294.0, 1.1694789851786438, 1.3002342687176305, 0.1966923062006253], "isController": false}, {"data": ["Cari Pesanan", 4920, 152, 3.089430894308943, 2103.6786585365785, 1, 5717, 2041.0, 2876.9000000000005, 3295.95, 4075.16, 42.03295999179844, 414.61198170295427, 8.014785622292846], "isController": false}, {"data": ["Checkout", 355, 19, 5.352112676056338, 2034.0253521126772, 2, 3718, 2027.0, 2594.2000000000003, 3126.7999999999997, 3552.8399999999997, 3.0769497460433026, 5.757676190584534, 1.0208647528905994], "isController": false}, {"data": ["Laporan Omzet-1", 26, 0, 0.0, 2105.807692307692, 1546, 3320, 2015.0, 2556.9, 3070.799999999999, 3320.0, 0.3224166366984536, 0.352013476395382, 0.054785639438995046], "isController": false}, {"data": ["Laporan Omzet", 1406, 32, 2.275960170697013, 2121.699146514935, 1, 5643, 2044.0, 2808.2, 3282.2999999999997, 4116.690000000002, 12.121525622456721, 41.27360682741051, 2.0740587174115457], "isController": false}, {"data": ["Login", 300, 24, 8.0, 3414.4099999999994, 2, 7177, 3379.0, 6108.6, 6559.05, 6895.920000000001, 7.6893502499038835, 30.315763968986285, 3.6246325531846724], "isController": false}, {"data": ["Buka Checkout", 368, 14, 3.8043478260869565, 1996.1630434782608, 2, 3782, 2012.0, 2645.5000000000005, 2943.85, 3692.41, 3.147397410239305, 5.759331675176614, 0.5233356692923488], "isController": false}, {"data": ["Laporan Omzet-0", 26, 0, 0.0, 2214.461538461538, 1595, 3325, 2101.0, 2826.0000000000005, 3263.0499999999997, 3325.0, 0.3179183683451126, 0.09220874550634614, 0.05464221955931623], "isController": false}, {"data": ["Buka Login", 300, 0, 0.0, 1492.5766666666661, 5, 3324, 1570.0, 2913.0000000000005, 2987.0, 3180.99, 8.798169980644026, 10.310355446067218, 1.0997712475805033], "isController": false}, {"data": ["Login-0", 291, 0, 0.0, 1830.182130584192, 58, 3852, 1707.0, 3188.4, 3421.1999999999985, 3766.879999999999, 7.809983896940419, 2.8906092743558776, 2.536677443974772], "isController": false}, {"data": ["Login-1", 291, 15, 5.154639175257732, 1689.4158075601367, 2, 3800, 1647.0, 3128.0, 3395.9999999999986, 3766.3999999999996, 7.4743790614645675, 27.019500046554338, 1.2045934682659953], "isController": false}]}, function(index, item){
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
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["400/Bad Request", 3, 1.1673151750972763, 0.03538153084090105], "isController": false}, {"data": ["Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 254, 98.83268482490273, 2.9956362778629555], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 8479, 257, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 254, "400/Bad Request", 3, "", "", "", "", "", ""], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": [], "isController": false}, {"data": ["Cari Pesanan-1", 98, 1, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 1, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["Cari Pesanan", 4920, 152, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 152, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["Checkout", 355, 19, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 16, "400/Bad Request", 3, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["Laporan Omzet", 1406, 32, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 32, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["Login", 300, 24, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 24, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["Buka Checkout", 368, 14, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 14, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["Login-1", 291, 15, "Non HTTP response code: org.apache.http.conn.HttpHostConnectException/Non HTTP response message: Connect to localhost:8000 [localhost/127.0.0.1, localhost/0:0:0:0:0:0:0:1] failed: Connection refused: connect", 15, "", "", "", "", "", "", "", ""], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
