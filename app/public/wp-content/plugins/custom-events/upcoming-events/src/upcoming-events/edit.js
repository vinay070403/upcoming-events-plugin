// /**
//  * Retrieves the translation of text.
//  *
//  * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-i18n/
//  */
// import { __ } from '@wordpress/i18n';

// /**
//  * React hook that is used to mark the block wrapper element.
//  * It provides all the necessary props like the class name.
//  *
//  * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-block-editor/#useblockprops
//  */
// import { useBlockProps } from '@wordpress/block-editor';

// /**
//  * Lets webpack process CSS, SASS or SCSS files referenced in JavaScript files.
//  * Those files can contain any CSS code that gets applied to the editor.
//  *
//  * @see https://www.npmjs.com/package/@wordpress/scripts#using-css
//  */
// import './editor.scss';

// /**
//  * The edit function describes the structure of your block in the context of the
//  * editor. This represents what the editor will render when the block is used.
//  *
//  * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-edit-save/#edit
//  *
//  * @return {Element} Element to render.
//  */
// export default function Edit() {
// 	return (
// 		<p { ...useBlockProps() }>
// 			{ __(
// 				'Upcoming Events – hello from the editor!',
// 				'upcoming-events'
// 			) }
// 		</p>
// 	);
// }

import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import { Spinner } from '@wordpress/components';

export default function Edit() {
    // Fetch event posts
    const events = useSelect( ( select ) => {
        return select( 'core' ).getEntityRecords( 'postType', 'event', {
            per_page: 5,
            orderby: 'meta_value',
            meta_key: '_ce_event_date',
            order: 'ASC'
        } );
    }, [] );

    if ( ! events ) {
        return <Spinner />;
    }

    if ( events.length === 0 ) {
        return <p>{ __( 'No upcoming events found.', 'custom-events' ) }</p>;
    }

    return (
        <div className="upcoming-events-block">
            <h3>{ __( 'Upcoming Events', 'custom-events' ) }</h3>
            <ul>
                { events.map( ( event ) => (
                    <li key={ event.id }>
                        <strong>{ event.title.rendered }</strong>
                        <br />
                        Date: { event.meta._ce_event_date }
                        <br />
                        Venue: { event.meta._ce_event_venue }
                    </li>
                ) ) }
            </ul>
        </div>
    );
}
