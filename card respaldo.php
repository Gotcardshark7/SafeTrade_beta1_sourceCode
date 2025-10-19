               echo "<div class='modalArticle justify-content-center align-items-center'>";
                echo "<div class='ShowArticle bg-dark'>";
                echo "<div class='d-flex justify-content-end'>";            
                echo "<button class='btnModalMenu m-3' onclick='closeArcticle()'>";
                echo "<svg fill='#33CC99' class='p-2' height='40px' width='40px' version='1.1' id='Capa_1' xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink'
             viewBox='0 0 460.775 460.775' xml:space='preserve'>
                        <path d='M285.08,230.397L456.218,59.27c6.076-6.077,6.076-15.911,0-21.986L423.511,4.565c-2.913-2.911-6.866-4.55-10.992-4.55
                        c-4.127,0-8.08,1.639-10.993,4.55l-171.138,171.14L59.25,4.565c-2.913-2.911-6.866-4.55-10.993-4.55
                        c-4.126,0-8.08,1.639-10.992,4.55L4.558,37.284c-6.077,6.075-6.077,15.909,0,21.986l171.138,171.128L4.575,401.505
                        c-6.074,6.077-6.074,15.911,0,21.986l32.709,32.719c2.911,2.911,6.865,4.55,10.992,4.55c4.127,0,8.08-1.639,10.994-4.55
                        l171.117-171.12l171.118,171.12c2.913,2.911,6.866,4.55,10.993,4.55c4.128,0,8.081-1.639,10.992-4.55l32.709-32.719
                        c6.074-6.075,6.074-15.909,0-21.986L285.08,230.397z'/>";
                echo "</svg>";
                echo "</button>";
                echo "</div>";
                echo "<h4 class='text-center' style='color:#33CC99;'>Article published by ".$row['user_name']."</h4>";
                echo "<div class= 'd-flex justify-content-center'>";
                echo    "<div class= 'aticlesDiv d-flex justify-content-center align-items-center'>";
                echo        "<div class='imageOfArticle'>";
                echo        "</div>";
                echo    "</div>"; 
                echo    "<div class= 'aticlesDiv'>";
                echo        "<div class='mt-5'>";
                echo             "<h4 class='text-center text-primary'>test_user_name</h4>";
                echo        "</div>";                   
                echo        "<div class='mt-5'>";
                echo             "<h4 class='text-center text-primary'>test_user_img</h4>";
                echo        "</div>";               
                echo        "<div class='mt-5'>";
                echo             "<h4 class='text-center text-primary'>description dkfmglkesfjnfilshbfjhbasfhgbaskfhbksbafkhgsdkbkf bksabfkhusabfihsabfibasifdb</h4>";
                echo        "</div>";                
                echo        "<div class='mt-5' mb-5>";
                echo             "<h4 class='text-center text-primary'>sistema de ratificacion</h4>";
                echo        "</div>";
                echo        "<div class='d-flex justify-content-center mt-5'>";
                echo            "<button>Buy</button>";
                echo        "</div>";
                echo    "</div>";
                echo "</div>";   
                echo "<div class= 'd-flex justify-content-center'>";
                echo    "<div class= 'aticlesComents d-flex justify-content-center align-items-center'>";
                echo        "<form method='POST'>";
                echo            "<textarea value='' class='comentary'>";
                echo            "</textarea>";
                echo        "</form>";
                echo    "</div>"; 
                echo "</div>";
                echo    "<div class='d-flex justify-content-center align-items-center'>";
                echo    "<div class='aticlesComents'>";
                echo    "</div>";
                echo "</div>";
                echo "</div>";
                echo "</div>";
