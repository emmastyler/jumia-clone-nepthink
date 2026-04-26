<?php 
include '../backend/conn.php';

$sql = "SELECT * from products";
$result = $conn->query($sql);
?>

<section class="flash-sales-container">
    <div class="flash-sales-header">
        <?php echo "cool"?>
        <p>Flash Sales</p>
        <p>Time Left <span id="flash-sales-countdown">23h:09m:30s</span></p>
        <p>See all</p>
    </div>
    <div class="flash-sales-slider-container">
    <div class="flash-sales-slider">
        <div class="flash-sales-slides">

      
                    <?php 
                        if($result->num_rows > 0){
                            //$data = $result->fetch_assoc();
                            //var_dump($data);
                            while($row = $result->fetch_assoc() ){?>
                                <div class="flash-sale-card">
                                    <div class="flash-sales-image" style="background-image:url('assets/images/powerbank.jpg');">
                                        <div><p>-32%</p></div>
                                    </div>
                                        <div class="flash-sales-description">
                                        <p><?php echo $row["name"]?></p>
                                        <del><?php echo $row['price']?></del>
                                        <p><?php echo $row["item_left"]?></p>
                                        <div class="flash-sales-items-left-progress">
                                            <div class=""></div>
                                        </div>
                                    </div>      
                                </div>
                            <?php }
                        }
                    ?>
           




            <!--<div class="flash-sale-card">
                <div class="flash-sales-image" style="background-image:url('assets/images/ac.jpg');">
                    <div><p>-32%</p></div>
                </div>
                <div class="flash-sales-description">
                    <p class="flash-sales-title ">EASYPIE 30000 Mah UI Power bank</p> 
                    <p>N 10,128</p>
                    <del>N14,900</del>
                    <p>350 items left</p>
                    <div class="flash-sales-items-left-progress">
                        <div class=""></div>
                    </div>
                </div>      
            </div>
            <div class="flash-sale-card">
                <div class="flash-sales-image" style="background-image:url('assets/images/fridge.jpg');">
                    <div><p>-32%</p></div>
                </div>
                <div class="flash-sales-description">
                    <p class="flash-sales-title ">EASYPIE 30000 Mah UI Power bank</p> 
                    <p>N 10,128</p>
                    <del>N14,900</del>
                    <p>350 items left</p>
                    <div class="flash-sales-items-left-progress">
                        <div class=""></div>
                    </div>
                </div>      
            </div>
            <div class="flash-sale-card">
                <div class="flash-sales-image" style="background-image:url('assets/images/iron.jpg');">
                    <div><p>-32%</p></div>
                </div>
                <div class="flash-sales-description">
                    <p class="flash-sales-title ">EASYPIE 30000 Mah UI Power bank</p> 
                    <p>N 10,128</p>
                    <del>N14,900</del>
                    <p>350 items left</p>
                    <div class="flash-sales-items-left-progress">
                        <div class=""></div>
                    </div>
                </div>      
            </div>
            <div class="flash-sale-card">
                <div class="flash-sales-image" style="background-image:url('assets/images/redmi.jpg');">
                    <div><p>-32%</p></div>
                </div>
                <div class="flash-sales-description">
                    <p class="flash-sales-title ">EASYPIE 30000 Mah UI Power bank</p> 
                    <p>N 10,128</p>
                    <del>N14,900</del>
                    <p>350 items left</p>
                    <div class="flash-sales-items-left-progress">
                        <div class=""></div>
                    </div>
                </div>      
            </div>
            <div class="flash-sale-card">
                <div class="flash-sales-image" style="background-image:url('assets/images/fan.jpg');">
                    <div><p>-32%</p></div>
                </div>
                <div class="flash-sales-description">
                    <p class="flash-sales-title ">EASYPIE 30000 Mah UI Power bank</p> 
                    <p>N 10,128</p>
                    <del>N14,900</del>
                    <p>350 items left</p>
                    <div class="flash-sales-items-left-progress">
                        <div class=""></div>
                    </div>
                </div>      
            </div>
            <div class="flash-sale-card">
                <div class="flash-sales-image" style="background-image:url('assets/images/washing.jpg');">
                    <div><p>-32%</p></div>
                </div>
                <div class="flash-sales-description">
                    <p class="flash-sales-title ">EASYPIE 30000 Mah UI Power bank</p> 
                    <p>N 10,128</p>
                    <del>N14,900</del>
                    <p>350 items left</p>
                    <div class="flash-sales-items-left-progress">
                        <div class=""></div>
                    </div>
                </div>      
            </div>
            <div class="flash-sale-card">
                <div class="flash-sales-image" style="background-image:url('assets/images/watch.jpg');">
                    <div><p>-32%</p></div>
                </div>
                <div class="flash-sales-description" >
                    <p class="flash-sales-title ">EASYPIE 30000 Mah UI Power bank</p> 
                    <p>N 10,128</p>
                    <del>N14,900</del>
                    <p>350 items left</p>
                    <div class="flash-sales-items-left-progress">
                        <div class=""></div>
                    </div>
                </div>      
            </div>
            <div class="flash-sale-card">
                <div class="flash-sales-image" style="background-image:url('assets/images/tv.jpg');">
                    <div><p>-32%</p></div>
                </div>
                <div class="flash-sales-description">
                    <p class="flash-sales-title ">EASYPIE 30000 Mah UI Power bank</p> 
                    <p>N 10,128</p>
                    <del>N14,900</del>
                    <p>350 items left</p>
                    <div class="flash-sales-items-left-progress">
                        <div class=""></div>
                    </div>
                </div>      
            </div>
            <div class="flash-sale-card">
                <div class="flash-sales-image" style="background-image:url('assets/images/iron.jpg');">
                    <div><p>-32%</p></div>
                </div>
                <div class="flash-sales-description">
                    <p class="flash-sales-title ">EASYPIE 30000 Mah UI Power bank</p> 
                    <p>N 10,128</p>
                    <del>N14,900</del>
                    <p>350 items left</p>
                    <div class="flash-sales-items-left-progress">
                        <div class=""></div>
                    </div>
                </div>      
            </div>
            <div class="flash-sale-card">
                <div class="flash-sales-image" style="background-image:url('assets/images/watch.jpg');">
                    <div><p>-32%</p></div>
                </div>
                <div class="flash-sales-description">
                    <p class="flash-sales-title ">Nike Air Max Ultra Super Limited Edition 2025 Super Speed</p> 
                    <p>N 10,128</p>
                    <del>N14,900</del>
                    <p>350 items left</p>
                    <div class="flash-sales-items-left-progress">
                        <div class=""></div>
                    </div>
                </div>      
            </div>-->
        </div>
    </div>
    </div>
</section>
<script>

</script>