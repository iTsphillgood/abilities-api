( function ( wp ) {
    const { subscribe } = wp.data;

    subscribe( () => {
        const { isTyping } = wp.data.select( 'core/block-editor' );
        if ( isTyping() ) {
            console.log( 'User is typing...' );
        }
    } );
} )( window.wp );
