<?php 
include 'aside.php';
?>
<!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <h1>add category</h1>
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                          <label for="">category name</label>
                          <input type="text" name="catname" id="" class="form-control" placeholder="" aria-describedby="helpId">
                         
                        </div>
                        <div class="form-group">
                          <label for="">category description</label>
                          <input type="text" name="" id="catdes" class="form-control" placeholder="" aria-describedby="helpId">
                         
                        </div>
                        <div class="form-group">
                          <label for="">category image</label>
                          <input type="file" name="image" id="" class="form-control" placeholder="" aria-describedby="helpId">
                         
                        </div>
                        <input type="submit" value="add" name="addcat" class="btn btn-info">
                    </form>
                    <?php 
                    include('connection.php');
                    if(isset($_POST['addcat'])){
                        $catname=$_POST['catname'];
                        $catdes=$_POST['catdes'];
                        $catimage=$_FILES['image']['name'];
                       $cattmpimage= $_FILES['image']['tmp_name'];
                       $destination='img/'.$catimage;
                      $extension= pathinfo($catimage,PATHINFO_EXTENSION);
                      if($extension=='png' || $extension=='jpg' ||  $extension=='jpeg'){
                        if(move_uploaded_file($cattmpimage,$destination)){
                            mysqli_query($con,"INSERT INTO `categories`(`name`, `des`, `image`) VALUES ('$catname','$catdes','$catimage')");
                            echo "<script>alert('category uploaded successfully')</script>";
                        }
                        else{
                            echo "<script>alert('error')</script>";
                        }
                      }
                      else{
                        echo "<script>alert('extension does not matched') </script>";
                      }
                    }?>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
           <?php include
           ('footer.php');?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>

</body>

</html>