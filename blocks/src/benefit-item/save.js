import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function save({ attributes }) {
  const { 
    title = '', 
    description = '', 
    media = {} 
  } = attributes;
  
  const blockProps = useBlockProps.save({
    className: 'benefit-item'
  });

  const hasImage = media && media.url;

  return (
    <div {...blockProps}>
      <div className="benefit-item-content">
        <div className="benefit-icon-wrapper">

          {hasImage && (
            <img 
              src={media.url} 
              alt={media.alt || ''} 
              className="benefit-icon"
              loading="lazy" 
              width={media.width}
              height={media.height}
            />
          )}
        </div>
        
        <RichText.Content
          tagName="h3"
          className="benefit-title"
          value={title}
        />
        
        <RichText.Content
          tagName="p"
          className="benefit-description"
          value={description}
        />
      </div>
    </div>
  );
}