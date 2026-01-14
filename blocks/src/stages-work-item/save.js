import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function Save({ attributes }) {
  const { 
    title = '', 
    description = '',
  } = attributes;
  
  return (
    <li className='stage-work__item'>
        <div className="stage-work__item-number"></div>
        <div className="stage-work__item-content">
          <RichText.Content
          tagName="h3"
          className="stage-work__item-title"
          value={title}
          />
          
          <RichText.Content
          tagName="p"
          className="stage-work__item-description"
          value={description}
          />
        </div>
    </li>
  );
}