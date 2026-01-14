import { __ } from '@wordpress/i18n';
import { 
    useBlockProps, 
    RichText,
    InspectorControls
} from '@wordpress/block-editor';
import { 
    PanelBody, 
    TextControl, 
    SelectControl, 
    RangeControl, 
    Spinner
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';

export default function Edit({ attributes, setAttributes }) {
    const { 
        title, 
        category, 
        postsPerPage
    } = attributes;

    // Получаем отзывы с CMB2 полями
    const { reviews, isLoading, categories } = useSelect((select) => {
        const queryArgs = {
            per_page: postsPerPage,
            status: 'publish',
            orderby: 'date',
            order: 'desc',
            _fields: 'id,title,content,excerpt,featured_media,_review_text'
        };
        
        if (category && category !== '') {
            queryArgs['review_category'] = category;
        }
        
        return {
            reviews: select('core').getEntityRecords('postType', 'review', queryArgs),
            isLoading: select('core/data').isResolving('core', 'getEntityRecords', [
                'postType',
                'review',
                queryArgs
            ]),
            categories: select('core').getEntityRecords('taxonomy', 'review_category', { per_page: -1 })
        };
    }, [category, postsPerPage]);

    const categoryOptions = [
        { label: __('Все категории', 'my-theme'), value: '' }
    ];
    
    if (categories) {
        categories.forEach((cat) => {
            categoryOptions.push({
                label: cat.name,
                value: cat.id.toString()
            });
        });
    }

    return (
        <div {...useBlockProps()}>
            <InspectorControls>
                <PanelBody title={__('Настройки отзывов', 'my-theme')} initialOpen={true}>
                    
                    <SelectControl
                        label={__('Категория отзывов', 'my-theme')}
                        value={category}
                        options={categoryOptions}
                        onChange={(value) => setAttributes({ category: value })}
                    />
                    
                    <RangeControl
                        label={__('Количество отзывов', 'my-theme')}
                        value={postsPerPage}
                        onChange={(value) => setAttributes({ postsPerPage: value })}
                        min={1}
                        max={8}
                    />
                    
                </PanelBody>
            </InspectorControls>

            <div className="reviews-block-editor">
                <RichText
                tagName="h2"
                className=""
                value={title}
                onChange={(value) => setAttributes({ title: value })}
                placeholder={__('Заголовок блока...', 'my-theme')}
                allowedFormats={[]}
                />
                
                <div className="reviews-block-preview">
                    {isLoading ? (
                        <div style={{ padding: '40px', textAlign: 'center' }}>
                            <Spinner />
                            <p>{__('Загрузка отзывов...', 'my-theme')}</p>
                        </div>
                    ) : (
                        <>
                            {reviews && reviews.length > 0 ? (
                                <div className={`reviews-preview`}>
                                    {reviews.map((review) => {
                                        const reviewText = review._review_text || 
                                                          review.content?.rendered || 
                                                          review.excerpt?.rendered;
                                        
                                        return (
                                            <div key={review.id} className="review-preview-item">
                                                <div className="review-preview-content">
                                                    <h4>{review.title?.rendered || __('Без названия', 'my-theme')}</h4>
                                                    
                                                    <div className="review-preview-excerpt">
                                                        {reviewText ? (
                                                            <div dangerouslySetInnerHTML={{ 
                                                                __html: reviewText.substring(0, 150) + '...' 
                                                            }} />
                                                        ) : (
                                                            <p>{__('Нет текста отзыва', 'my-theme')}</p>
                                                        )}
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        );
                                    })}
                                </div>
                            ) : (
                                <div style={{ padding: '40px', textAlign: 'center' }}>
                                    <p>{__('Отзывы не найдены.', 'my-theme')}</p>
                                </div>
                            )}
                        </>
                    )}
                </div>
            </div>
        </div>
    );
}