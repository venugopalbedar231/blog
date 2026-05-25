<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true){
	echo '<script language="javascript">';
    echo 'window.location="../home/";';
    echo '</script>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>
    <script type="text/javascript" src="../common/jquery-3.5.1.min.js"></script>
    <link rel="stylesheet" href="trumboyg/ui/trumbowyg.min.css">
	<link rel="stylesheet" href="trumboyg/plugins/highlight/ui/trumbowyg.highlight.min.css">
  <link rel="stylesheet" href="trumboyg/plugins/specialchars/ui/trumbowyg.specialchars.min.css">
  <link rel="stylesheet" href="trumboyg/plugins/table/ui/trumbowyg.table.min.css">
	
    <!-- <link href="CLEditor/jquery.cleditor.css" rel="stylesheet"> -->
    <!-- Linking CKEDITOR -->
    <!-- <script src="./ckeditor/ckeditor.js"></script> -->
    <!-- <script type="text/javascript" src="CLEditor/jquery.cleditor.min.js"></script> -->
    <script type="text/javascript">
    
        // $(document).ready(function() {
        //     $("#maincontent").cleditor({
        //         controls: // controls to add to the toolbar
        //           "bold italic underline strikethrough subscript superscript | font size " +
        //           "style | color highlight removeformat | bullets numbering | outdent " +
        //           "indent | alignleft center alignright justify | undo redo | " +
        //           "rule image link unlink | cut copy paste pastetext | print source",
        //     });
        // });
    </script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Adding Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="../DynamicBlog">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <form class="d-flex">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>
<div class="container">
<?php
include '../config/config.php';
?>
<br><h1 align="center">Add Post</h1><br>
<form action="addbackend.php" method="post">
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1">Title</span>
        <input type="text" name="title" id="title" value="" class="form-control">
    </div>
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1">URL</span>
        <input type="text" name="url" id="url" value="" class="form-control">
    </div>
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1">Author</span>
        <input type="text" name="author" id="url" value="" class="form-control">
    </div>
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1">Thumbnail Url</span>
        <input type="text" name="thumbnail" id="thumbnail" value="" class="form-control">
    </div>
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1">Meta Keywords</span>
        <input type="text" name="meta_keywords" id="meta_keywords" value="" class="form-control">
    </div>
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1">Meta Description</span>
        <input type="text" name="meta_desc" id="meta_desc" value="" class="form-control">
    </div>
    Post : <textarea name="maincontent" id="maincontentdiv" cols="140" rows="10" value="" class="form-control"></textarea>
    Status : Active <input type="checkbox" name="status" id="" value='active' checked><br>
    Send Email Notification <input type="checkbox" name="emailnotification" id="emailnotification" value='emailnotification'><br>
    <input value="Save" type="submit" name="submit" class="btn btn-primary">
</form>
</div>
<script src="trumboyg/trumbowyg.min.js"></script>
<script src="trumboyg/plugins/fontsize/trumbowyg.fontsize.min.js"></script>
<script src="trumboyg/plugins/highlight/trumbowyg.highlight.min.js"></script>
<script src="trumboyg/plugins/history/trumbowyg.history.min.js"></script>
<script src="trumboyg/plugins/pasteembed/trumbowyg.pasteembed.min.js"></script>
<script src="trumboyg/plugins/pasteimage/trumbowyg.pasteimage.min.js"></script>
<script src="trumboyg/plugins/preformatted/trumbowyg.preformatted.min.js"></script>
<script src="trumboyg/plugins/ruby/trumbowyg.ruby.min.js"></script>
<script src="trumboyg/plugins/specialchars/trumbowyg.specialchars.min.js"></script>
<script src="trumboyg/plugins/table/trumbowyg.table.min.js"></script>
<script src="trumboyg/plugins/upload/trumbowyg.upload.min.js"></script>
<script src="trumboyg/plugins/colors/trumbowyg.colors.min.js"></script>

<script>
// CKEDITOR.replace('maincontent');
$('#maincontentdiv').trumbowyg({
  btnsDef: {
            // Create a new dropdown
            image: {
                dropdown: ['insertImage', 'upload'],
                ico: 'insertImage'
              }
          },
            btns: [
            ['viewHTML'],
            //['undo', 'redo'], // Only supported in Blink browsers
            ['formatting'],
            ['strong', 'em', 'del'],
            // ['superscript', 'subscript'],
            ['link'],
            ['fontsize'],
            ['foreColor', 'backColor'],
            ['image'],
            ['justifyLeft', 'justifyCenter', 'justifyRight', 'justifyFull'],
            ['unorderedList', 'orderedList'],
            ['horizontalRule'],
            // ['removeformat'],
            ['specialChars'],
            ['preformatted'],
            ['highlight'],
            ['historyUndo', 'historyRedo'],
            ['fullscreen'],
            ['table']
            ],
            plugins: {
        upload: {
            serverPath: 'https://api.cloudinary.com/v1_1/demo_project/image/upload',
            fileFieldName: 'file',
            urlPropertyName: 'data.secure_url',
            data: [
                {name: 'api_key', value: '112233445566778'},
                {name: 'timestamp', value: Date.now() / 1000 | 0},
                {name: 'upload_preset', value: 'mypreset'}
            ],
            success: function (data) {
                console.log(data);
            },
            error: function (error) {
                console.log(error.responseText);
            }
        }
    },
            autogrow: true,
            changeActiveDropdownIcon: true,
            imageWidthModalEdit: true,
            urlProtocol: true,
            alt: 'Error loading Image',
            btnsDef: {
              // Create a new dropdown
              image: {
                  dropdown: ['insertImage', 'upload'],
                  ico: 'insertImage'
                }
            },
            plugins: {
              // Add imagur parameters to upload plugin for demo purposes
              upload: {
                  serverPath: 'https://api.imgur.com/3/image',
                  fileFieldName: 'image',
                  headers: {
                      'Authorization': 'Client-ID xxxxxxxxxxxx'
                  },
                  urlPropertyName: 'data.link'
              }
          }
        });
</script>
</body>
</html>