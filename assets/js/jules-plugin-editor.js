( function ( wp ) {
    const { domReady } = wp;
    const { createElement, render } = wp.element;

    domReady( function () {
        const editor = document.querySelector( '.plugin-editor-codemirror' );
        if ( ! editor ) {
            return;
        }

        const julesIcon = createElement(
            'div',
            {
                className: 'jules-plugin-editor-icon',
                onClick: () => {
                    const modal = document.getElementById( 'jules-plugin-editor-modal' );
                    if ( modal ) {
                        modal.style.display = 'block';
                    }
                },
            },
            createElement(
                'span',
                {
                    className: 'dashicons dashicons-star-filled',
                }
            )
        );

        const julesContainer = document.createElement( 'div' );
        editor.parentNode.insertBefore( julesContainer, editor.nextSibling );
        render( julesIcon, julesContainer );

        const scanCodeButton = document.getElementById( 'jules-scan-code-button' );
        if ( scanCodeButton ) {
            scanCodeButton.addEventListener( 'click', () => {
                const code = document.getElementById( 'newcontent' ).value;
                const resultsContainer = document.getElementById( 'jules-scan-results' );
                resultsContainer.innerHTML = 'Scanning...';

                wp.apiFetch( {
                    path: '/jules/v1/scan-code',
                    method: 'POST',
                    data: { code },
                } ).then( ( results ) => {
                    resultsContainer.innerHTML = results;
                } );
            } );
        }
    } );
} )( window.wp );
