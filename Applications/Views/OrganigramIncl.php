<!DOCTYPE html>
<html>
<head>
  
 <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/2.0.2/anime.min.js"></script>
 <link href='https://fonts.googleapis.com/css?family=Lato' rel='stylesheet'>
 <script src ="../../assets/js/orgchart.js"></script>

    <style>
      


/*--------------------------------------------------------------
# Offcanvas
--------------------------------------------------------------*/
/*CSS*/

#tree {
    width: 100%;
    height: 100%;
}

/*--------------------------------------------------------------
# Offcanvas
--------------------------------------------------------------*/

#offcanvasRight{
background: rgb(2,0,36);
background: radial-gradient(circle, rgba(2,0,36,1) 0%, rgba(54,129,227,1) 0%, rgba(15,26,136,1) 100%, rgba(54,129,227,1) 100%);

}



#tree {
    width: 100%;
    height: 100%;
}






    </style>

</head>
<body>


   <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-7W0D5D6VPS"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-7W0D5D6VPS');
</script>

    <!-- <div class="fixed-top container-fluid bg-dark">
  <div class="row">
    <div class="col-md-5">salut</div>
  </div>
</div> -->

<!-- ======= Header ======= -->



  <div id="tree" style="background:url(../../assets/img/img-bg-services.jpg); background-size: cover; border-radius: 16px;">

  </div>

<!-- <select style="font-size: 14px;padding: 10px;background-color: #F57C00;color: #ffffff;width: 100px;z-index:2;" id="selectTemplate">
    <option>01</option>
    <option>02</option>
    <option>03</option>
    <option>04</option>
    <option>05</option>
    <option>06</option>
    <option>07</option>
    <option>08</option>
    <option>09</option>
    <option>10</option>
    <option>11</option>
</select> -->
 
  

      <script> 

      
//JavaScript

var chart = new OrgChart(document.getElementById("tree"), {
    template: 'mery',    
    mouseScrool: OrgChart.none,
    layout: OrgChart.mixed,
    enableSearch: false,
    nodeBinding: {
        img_0: "img",
        field_0: "name",
        field_1: "title"
    },

    align: OrgChart.ORIENTATION,
    toolbar: {
        fullScreen: true,
        zoom: true,
        fit: true,
        expandAll: true
    },

    // clinks: [
    //     { from: 15, to: 24 }
    // ],


});

chart.load([
    { id: "1", name: "Directeur Général", title: "", email: "amber@domain.com" },

    { id: "2", pid: "1", name: "Directeur des Opérations", title: "", email: "ava@domain.com", img: "" },

    { id: "5", pid: "2", name: "Directeur des Opérations Adjoin", title: "", email: "jay@domain.com", img: "" },


    { id: "4", pid: "2", name: "Directeur Technique", title: "", email: "jay@domain.com", img: "" },

    { id: "3", pid: "4", name: "Chef des Projets", title: "", img: "" },

 
   { id: "8", pid: "3", name: "Support Administratif & Outils", title: "", email: "kohen@domain.com", img: "" },
    { id: "9", pid: "3", name: "Fonctionnel", title: "", img: "" },
    { id: "12", pid: "3", name: "DATA & Intégration", title: "", email: "kohen@domain.com", img: "" },
    { id: "13", pid: "3", name: "Support Dev/Application", title: "", img: "" },
    { id: "14", pid: "3", name: "Reporting", title: "", email: "kohen@domain.com", img: "" },
    { id: "15", pid: "3", name: "Département Innovation", title: "", img: "" },
    { id: "16", pid: "3", name: "Département Test &Q A ", title: "", email: "kohen@domain.com", img: "" },
    { id: "17", pid: "3", name: "Département Support Client", title: "", img: "" },
    
    { id: "18", pid: "3", name: "Département Infographie", title: "", email: "kohen@domain.com", img: "" },
    { id: "19", pid: "3", name: "Département Drones/IOT", title: "", img: "" },
    { id: "20", pid: "3", name: "Département Intégration", title: "", email: "kohen@domain.com", img: "" },
    { id: "21", pid: "3", name: "Services Généraux", title: "", img: "" },
    

    { id: "10", pid: "8", name: "", title: "", img: "" },

    { id: "22", pid: "3", name: "Département Communication", title: "", img: "", tags: ["assistant", "menu-without-add"] },

    { id: "23", pid: "3", name: "Département Secrétariat", title: "", img: "", tags: ["assistant", "menu-without-add"] },

    { id: "24", pid: "3", name: "Département cartographie", title: "", img: "", tags: ["assistant", "menu-without-add"] },





  
]);

document.getElementById("selectTemplate").addEventListener("change", function () {
    chart.config.template = this.value;
    chart.draw();
});


function preview() {
    OrgChart.pdfPrevUI.show(chart, {
        format: 'A4'
    });
}

function nodePdfPreview(nodeId) {
    OrgChart.pdfPrevUI.show(chart, {
        format: 'A4',
        nodeId: nodeId
    });
}

function addSharholder(nodeId) {
    chart.addNode({ id: OrgChart.randomId(), pid: nodeId, tags: ["menu-without-add"] });
}

function addAssistant(nodeId) {
    var node = chart.getNode(nodeId);
    var data = { id: OrgChart.randomId(), pid: node.stParent.id, tags: ["assistant"] };
    chart.addNode(data);
}


function addDepartment(nodeId) {
    var node = chart.getNode(nodeId);
    var data = { id: OrgChart.randomId(), pid: node.stParent.id, tags: ["department"] };
    chart.addNode(data);
}



function addManager(nodeId) {
    chart.addNode({ id: OrgChart.randomId(), stpid: nodeId });
}


        </script> 
   