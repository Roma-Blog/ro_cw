import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';

export default function Save({ attributes }) {
  const { title = "Этапы работы", media = {}} = attributes;
  
  const blockProps = useBlockProps.save({
    className: `stages-work-block`
  });

  const hasImage = media && media.url;

  return (
    <section {...blockProps}>
      <div className='stages-work__container'>
        <h2 className='stages-work__title'>{title}</h2>
        <div className="stages-work__grid">
          <div className="stages-work__img-cont">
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
          <ol className="stages-work__list">
            <InnerBlocks.Content />
          </ol>
        </div>

      </div>
    </section>
  );
}