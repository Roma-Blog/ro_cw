import { __ } from '@wordpress/i18n';
import { 
  useBlockProps, 
  InnerBlocks,
  RichText,
  InspectorControls,
  MediaUpload, 
  MediaUploadCheck, 
  MediaPlaceholder 
} from '@wordpress/block-editor';
import { 
  PanelBody, 
  TextControl
} from '@wordpress/components';

const ALLOWED_BLOCKS = ['my-theme/stage-work-item'];

const TEMPLATE = [
  ['my-theme/stage-work-item', { 
    title: __('Первый этап', 'my-theme'),
    description: __('Описание первого этапа', 'my-theme')
  }],
  ['my-theme/stage-work-item', { 
    title: __('Второй этап', 'my-theme'),
    description: __('Описание второго этапа', 'my-theme')
  }],
  ['my-theme/stage-work-item', { 
    title: __('Третий этап', 'my-theme'),
    description: __('Описание третьего этапа', 'my-theme')
  }],
];

export default function Edit({ attributes, setAttributes }) {
  const { title = "Этапы работы", media = { id: 0, url: '', alt: '', sizes: {} } } = attributes;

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
  
  const blockProps = useBlockProps({
    className: `stages-work-block`
  });


  return (
    <>
      <div {...blockProps}>
        <RichText
        tagName="h2"
        className=""
        value={title}
        onChange={(value) => setAttributes({ title: value })}
        placeholder={__('Заголовок блока...', 'my-theme')}
        allowedFormats={[]}
        />
        <div className='stages-work-content'>
          <div className="stages-work-img">
            {(!media || !media.url) ? (
              <MediaPlaceholder
                icon="format-image"
                labels={{ title: __('Выберите изображение', 'my-theme') }}
                onSelect={onSelectImage}
                allowedTypes={['image']}
                accept="image/*"
              />
            ) : (
              <div className="stages-work-image-container">
                <MediaUploadCheck>
                  <MediaUpload
                    onSelect={onSelectImage}
                    allowedTypes={['image']}
                    value={media.id}
                    render={({ open }) => (
                      <button 
                        className="stages-work-replace-btn"
                        onClick={open}
                        aria-label={__('Заменить изображение', 'my-theme')}
                      >
                        {__('✎', 'my-theme')}
                      </button>
                    )}
                  />
                </MediaUploadCheck>
                
                <img 
                  src={media.url} 
                  alt={media.alt} 
                  className="stages-work-image"
                />
                
                <button 
                  className="stages-work-remove-btn"
                  onClick={onRemoveImage}
                  aria-label={__('Удалить изображение', 'my-theme')}
                >
                  {__('×', 'my-theme')}
                </button>
              </div>
            )}
          </div>
          <div className="stages-container">
            <InnerBlocks
              allowedBlocks={ALLOWED_BLOCKS}
              template={TEMPLATE}
              templateLock={false}
              orientation="horizontal"
              renderAppender={() => (
                <div className="stages-appender">
                  <InnerBlocks.ButtonBlockAppender 
                    label={__('Добавить этап', 'my-theme')}
                  />
                </div>
              )}
            />
          </div>
        </div>

      </div>
    </>
  );
}