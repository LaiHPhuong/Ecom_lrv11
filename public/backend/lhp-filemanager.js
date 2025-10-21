$(document).ready(function () {
    var finder = new CKFinder();
    finder.basePath = '/backend/ck/ckfinder/';
    finder.connectorPath = '/backend/ck/ckfinder/core/connector/php/connector.php';
    finder.height = 500;
    finder.appendTo('fileManager');
});