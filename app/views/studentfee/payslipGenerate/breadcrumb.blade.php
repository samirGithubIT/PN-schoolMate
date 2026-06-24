<div id='breadcrumb' class='row'>
	<div class='col-sm-6 pdd-left-0'>
        <h3 class='title-type-a'>Student Fee</h3>
        <div class="page-breadcrumb">
            <ol class="breadcrumb">

                @if(isset($breadcrumb))
                    <?php
                        
                        $breadcrumbs = explode('|', $breadcrumb);

                        $items_bread = count($breadcrumbs);
                        $current_bread = 0;

                        foreach($breadcrumbs as $breadcrumb) {

                            $pos = strpos($breadcrumb, ':');

                            if($pos !== false) :
                                $text = substr($breadcrumb, $pos+1);
                                $route = substr($breadcrumb, 0, $pos);
                            else :
                                $text = $breadcrumb;
                            endif; 

                            /**
                             * check last breadcrumb
                             */
                            if(++$current_bread === $items_bread) :
                                echo "<li class='active'>$text</li>";
                            else :
                                echo '<li>' . link_to_route($route, $text) . '</li>';
                            endif; 

                        } 
                    ?>
                @endif
                
            </ol>
        </div>
    </div>

	<div id='log-info' class='col-sm-6'>
		<p class='align-right wclm'>
            Welcome 
            <span>
                @if(Auth::check())
                    {{ Auth::user()->name }}
                @endif
                !
            </span> 
            {{ link_to_route('user.logout', 'Logout', NULL, ['class' => 'btn btn-danger spl']) }}
        </p>
		{{-- <p class='align-right'><a href='' class='link-type-a'>Change Password</a> <a href='' class='link-type-b'>User Online(5)</a></p> --}}
	</div>		                    
</div> <!-- end breadcrumb -->