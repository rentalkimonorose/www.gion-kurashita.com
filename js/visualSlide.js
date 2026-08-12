( function( $ ) {
    $.fn.visualSlide = function( config ){
        $( this ).children().css( { "position" : "absolute",
                                    "top"      : 0,
                                    "opacity"  : 0 } );
        $( this ).css( { "width"    : config.width,
                         "height"   : config.height,
                         "position" : "relative",
                         "display"  : "block",
                         "overflow" : "hidden" } );

        var fadeInOut = function( $element ){
            var $children = $element.children(),
                current   = 0,
                time      = config.time,
                speed     = config.speed;
          
            $children.css( { transition : speed } )
                     .eq( current).css( { "opacity" : 1 } ).css( { "z-index" : 100 } );
          
            setInterval( function (){
                $children.eq( current ).css( { "opacity" : 0 } ).css( { "z-index" : 100 } );
                current = current === $children.length - 1 ? 0 : current += 1;
                $children.eq(current).css( { "opacity" : 1 } ).css( { "z-index" : 100 } );
            }, time);
        };

        fadeInOut( this );
    };
} )( jQuery );

