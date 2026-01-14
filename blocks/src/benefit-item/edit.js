import { __ } from '@wordpress/i18n';
import { 
  useBlockProps,
  RichText,
  MediaUpload, 
  MediaUploadCheck, 
  MediaPlaceholder 
} from '@wordpress/block-editor';
import { 
  TextControl
} from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { 
    title = '',
    description = '',
    media = { id: 0, url: '', alt: '', sizes: {} } 
  } = attributes;
  
  const blockProps = useBlockProps({
    className: 'benefit-item'
  });

  const onSelectImage = (newMedia) => {
    setAttributes({
      media: {
        id: newMedia.id,
        url: newMedia.url,
        alt: newMedia.alt || '',
        sizes: newMedia.sizes || {}
      }
    });
  };

  const onRemoveImage = () => {
    setAttributes({ 
      media: { id: 0, url: '', alt: '', sizes: {} } 
    });
  };

  return (
    <div {...blockProps}>
      <div className="benefit-item-content">
        <div className="benefit-icon-wrapper">

          {(!media || !media.url) ? (
            <MediaPlaceholder
              icon="format-image"
              labels={{ title: __('Выберите иконку', 'my-theme') }}
              onSelect={onSelectImage}
              allowedTypes={['image']}
              accept="image/*"
            />
          ) : (
            <div className="benefit-image-container">
              <MediaUploadCheck>
                <MediaUpload
                  onSelect={onSelectImage}
                  allowedTypes={['image']}
                  value={media.id}
                  render={({ open }) => (
                    <button 
                      className="benefit-replace-btn"
                      onClick={open}
                      aria-label={__('Заменить иконку', 'my-theme')}
                    >
                      {__('✎', 'my-theme')}
                    </button>
                  )}
                />
              </MediaUploadCheck>
              
              <img 
                src={media.url} 
                alt={media.alt} 
                className="benefit-icon"
              />
              
              <button 
                className="benefit-remove-btn"
                onClick={onRemoveImage}
                aria-label={__('Удалить иконку', 'my-theme')}
              >
                {__('×', 'my-theme')}
              </button>
            </div>
          )}
        </div>
        
        <RichText
          tagName="h3"
          className="benefit-title"
          value={title}
          onChange={(value) => setAttributes({ title: value })}
          placeholder={__('Заголовок преимущества...', 'my-theme')}
          allowedFormats={[]}
        />
        
        <RichText
          tagName="p"
          className="benefit-description"
          value={description}
          onChange={(value) => setAttributes({ description: value })}
          placeholder={__('Описание преимущества...', 'my-theme')}
        />
      </div>
    </div>
  );
}