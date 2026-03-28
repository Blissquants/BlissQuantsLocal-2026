/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

var chart = AmCharts.makeChart("chartdiv",{
  "type": "serial",
  "categoryField": "category",
  "categoryAxis": {
    "gridPosition": "start"
  },
  "graphs": [
    {
      "title": "Graph title",
      "valueField": "column-1"
    }
  ],
  "valueAxes": [
    {
      "title": "Axis title"
    }
  ],
 
  "titles": [
    {
      "size": 15,
      "text": "Chart Title"
    }
  ],
  "dataProvider": [
    {
      "category": "category 1",
      "column-1": 8
    },
    {
      "category": "category 2",
      "column-1": 10
    },
  ]
});
