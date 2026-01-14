import { __ } from '@wordpress/i18n';
import { 
    useBlockProps, 
    RichText,
    InspectorControls
} from '@wordpress/block-editor';
import { 
    PanelBody, 
    SelectControl, 
    RangeControl, 
    Spinner,
    PanelRow
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';

export default function Edit({ attributes, setAttributes }) {
    const { 
        title, 
        category
    } = attributes;


    const POSTS_PER_PAGE = 4;
    
    const { posts, isLoading, categories } = useSelect((select) => {
        const queryArgs = {
            per_page: POSTS_PER_PAGE,
            status: 'publish',
            orderby: 'date',
            order: 'desc',
            _embed: true
        };
        
        if (category && category !== 'all') {
            queryArgs.categories = parseInt(category);
        }
        
        return {
            posts: select('core').getEntityRecords('postType', 'post', queryArgs),
            isLoading: select('core/data').isResolving('core', 'getEntityRecords', [
                'postType',
                'post',
                queryArgs
            ]),
            categories: select('core').getEntityRecords('taxonomy', 'category', { 
                per_page: -1,
                orderby: 'name',
                order: 'asc'
            })
        };
    }, [category]);

    // Подготовка опций для выбора категории
    const categoryOptions = [
        { label: __('Все категории', 'my-theme'), value: 'all' }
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
                <PanelBody title={__('Настройки постов', 'my-theme')} initialOpen={true}>
                    <PanelRow>
                        <SelectControl
                            label={__('Категория', 'my-theme')}
                            value={category || 'all'}
                            options={categoryOptions}
                            onChange={(value) => setAttributes({ category: value })}
                        />
                    </PanelRow>
                
                </PanelBody>
            </InspectorControls>

            <div className="block-posts-editor">
                <RichText
                    tagName="h2"
                    className="block-title"
                    value={title}
                    onChange={(value) => setAttributes({ title: value })}
                    placeholder={__('Заголовок блока...', 'my-theme')}
                    allowedFormats={[]}
                />
                
                <div className="block-posts-preview">
                    {isLoading ? (
                        <div style={{ padding: '40px', textAlign: 'center' }}>
                            <Spinner />
                            <p>{__('Загрузка постов...', 'my-theme')}</p>
                        </div>
                    ) : (
                        <>
                            {posts && posts.length > 0 ? (
                                <div className="block-posts-preview-grid">
                                    {posts.map((post) => {
                                        // Получаем миниатюру
                                        const featuredImage = post._embedded?.['wp:featuredmedia']?.[0];
                                        const imageUrl = featuredImage?.source_url || 
                                                         featuredImage?.media_details?.sizes?.thumbnail?.source_url;
                                        const imageAlt = featuredImage?.alt_text || post.title.rendered;
                                        
                                        // Форматируем дату
                                        const postDate = new Date(post.date);
                                        const formattedDate = postDate.toLocaleDateString('ru-RU', {
                                            day: 'numeric',
                                            month: 'long',
                                            year: 'numeric'
                                        });
                                        
                                        // Получаем категории поста
                                        const postCategories = post._embedded?.['wp:term']?.[0] || [];
                                        
                                        return (
                                            <div key={post.id} className="block-posts-preview-item">
                                                <div className="block-posts-preview-image">
                                                    {imageUrl && (
                                                    <img 
                                                        src={imageUrl} 
                                                        alt={imageAlt} 
                                                    />
                                                    )}
                                                </div>
                                                <div className="block-posts-preview-content">
                                                    <h4 className="block-posts-preview-title">
                                                        {post.title.rendered}
                                                    </h4>
                                                    
                                                    <div className="block-posts-preview-meta">
                                                        <span className="block-posts-preview-date">
                                                            {formattedDate}
                                                        </span>
                                                        
                                                        {postCategories.length > 0 && (
                                                            <span className="block-posts-preview-categories">
                                                                {postCategories.map((cat, index) => (
                                                                    <span key={cat.id} className="block-posts-preview-category">
                                                                        {cat.name}
                                                                        {index < postCategories.length - 1 ? ', ' : ''}
                                                                    </span>
                                                                ))}
                                                            </span>
                                                        )}
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        );
                                    })}
                                </div>
                            ) : (
                                <div style={{ padding: '40px', textAlign: 'center' }}>
                                    <p>{__('Посты не найдены.', 'my-theme')}</p>
                                </div>
                            )}
                        </>
                    )}
                </div>
            </div>
        </div>
    );
}