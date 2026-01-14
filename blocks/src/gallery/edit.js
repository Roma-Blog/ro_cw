import { __ } from '@wordpress/i18n';
import { 
    useBlockProps, 
    InspectorControls,
    MediaPlaceholder,
    RichText
} from '@wordpress/block-editor';
import {
    PanelBody,
    Button,
    RadioControl
} from '@wordpress/components';
import { 
    MediaUpload,
    MediaUploadCheck
} from '@wordpress/block-editor';
import { 
    close, 
    chevronUp, 
    chevronDown,
    image as imageIcon
} from '@wordpress/icons';
import { useSelect } from '@wordpress/data';

export default function Edit({ attributes, setAttributes }) {
    const { 
        images = [], 
        title = 'Галерея',    
        galleryType = 'grid'
    } = attributes;

    const blockProps = useBlockProps({
        className: `gallery-block`
    });

    // Получаем данные изображений для превью в редакторе
    const imagePreviews = useSelect((select) => {
        const { getMedia } = select('core');
        return images.map(img => {
            const media = getMedia(img.id);
            return {
                ...img,
                previewUrl: media?.source_url || ''
            };
        });
    }, [images]);

    // Функция для добавления новых изображений
    const addImages = (newImages) => {
        const existingIds = images.map(img => img.id);
        const uniqueNewImages = newImages.filter(image => 
            !existingIds.includes(image.id)
        );
        
        if (uniqueNewImages.length === 0) return;
        
        // ВАЖНО: Сохраняем ТОЛЬКО id и alt, НЕ сохраняем URL!
        const formattedImages = uniqueNewImages.map((image) => ({
            id: image.id,
            alt: image.alt || ''
            // НЕ добавляем url, fullUrl, sizes!
        }));
        
        setAttributes({ images: [...images, ...formattedImages] });
    };

    // Функция для замены всех изображений
    const replaceImages = (newImages) => {
        // ВАЖНО: Сохраняем ТОЛЬКО id и alt, НЕ сохраняем URL!
        const formattedImages = newImages.map((image) => ({
            id: image.id,
            alt: image.alt || ''
            // НЕ добавляем url, fullUrl, sizes!
        }));
        setAttributes({ images: formattedImages });
    };

    const removeImage = (index) => {
        const newImages = images.filter((_, i) => i !== index);
        setAttributes({ images: newImages });
    };

    const moveImage = (fromIndex, toIndex) => {
        const newImages = [...images];
        const [movedImage] = newImages.splice(fromIndex, 1);
        newImages.splice(toIndex, 0, movedImage);
        setAttributes({ images: newImages });
    };

    // Если нет изображений, показываем MediaPlaceholder
    if (images.length === 0) {
        return (
            <div {...blockProps}>
                <MediaPlaceholder
                    icon={imageIcon}
                    labels={{
                        title: __('Галерея изображений', 'my-theme'),
                        instructions: __('Выберите изображения для галереи', 'my-theme')
                    }}
                    onSelect={replaceImages}
                    accept="image/*"
                    allowedTypes={['image']}
                    multiple
                />
            </div>
        );
    }

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Настройки галереи', 'my-theme')} initialOpen={true}>
                    <RadioControl
                        label={__('Тип галереи', 'my-theme')}
                        selected={galleryType}
                        options={[
                            { label: __('Сетка (Grid)', 'my-theme'), value: 'grid' },
                            { label: __('Слайдер (Slider)', 'my-theme'), value: 'slider' }
                        ]}
                        onChange={(value) => {
                            console.log('Changing galleryType to:', value); // Для отладки
                            setAttributes({ galleryType: value });
                        }}
                    />
                </PanelBody>
            </InspectorControls>

            <div {...blockProps}>
                <RichText
                    tagName="h2"
                    className="gallery-title"
                    value={title}
                    onChange={(value) => setAttributes({ title: value })}
                    placeholder={__('Введите заголовок галереи...', 'my-theme')}
                    allowedFormats={['core/bold', 'core/italic', 'core/link']}
                />
                
                <div className="gallery-edit-container">
                    {imagePreviews.map((image, index) => (
                        <div 
                            key={image.id || index} 
                            className={`gallery-edit-item`}
                        >
                            <div className="gallery-item-toolbar">
                                <span className="gallery-item-number">{index + 1}</span>
                                
                                <div className="gallery-item-actions">
                                    {index > 0 && (
                                        <Button
                                            icon={chevronUp}
                                            label={__('Переместить вверх', 'my-theme')}
                                            onClick={() => moveImage(index, index - 1)}
                                            className="gallery-move-btn"
                                            size="small"
                                        />
                                    )}
                                    
                                    {index < images.length - 1 && (
                                        <Button
                                            icon={chevronDown}
                                            label={__('Переместить вниз', 'my-theme')}
                                            onClick={() => moveImage(index, index + 1)}
                                            className="gallery-move-btn"
                                            size="small"
                                        />
                                    )}
                                    
                                    <Button
                                        icon={close}
                                        label={__('Удалить изображение', 'my-theme')}
                                        onClick={() => removeImage(index)}
                                        className="gallery-remove-btn"
                                        size="small"
                                    />
                                </div>
                            </div>
                            
                            <div className="gallery-image-wrapper">
                                <img
                                    src={image.previewUrl}
                                    alt={image.alt}
                                    className="gallery-edit-img"
                                    loading="lazy"
                                />
                            </div>
                        </div>
                    ))}
                </div>
                
                <div className="gallery-edit-actions">
                    <MediaUploadCheck>
                        <MediaUpload
                            onSelect={addImages}
                            allowedTypes={['image']}
                            multiple
                            render={({ open }) => (
                                <Button 
                                    variant="primary" 
                                    onClick={open}
                                    icon="plus"
                                >
                                    {__('Добавить изображения', 'my-theme')}
                                </Button>
                            )}
                        />
                    </MediaUploadCheck>
                    
                    <Button
                        variant="secondary"
                        onClick={() => setAttributes({ images: [] })}
                        icon="trash"
                    >
                        {__('Очистить галерею', 'my-theme')}
                    </Button>
                    
                    <MediaUploadCheck>
                        <MediaUpload
                            onSelect={replaceImages}
                            allowedTypes={['image']}
                            multiple
                            value={images.map(img => img.id)}
                            render={({ open }) => (
                                <Button 
                                    variant="tertiary" 
                                    onClick={open}
                                    icon="replace"
                                >
                                    {__('Заменить все', 'my-theme')}
                                </Button>
                            )}
                        />
                    </MediaUploadCheck>
                </div>
            </div>
        </>
    );
}