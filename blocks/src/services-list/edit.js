import { __ } from '@wordpress/i18n';
import {
  useBlockProps,
  InspectorControls,
  RichText
} from '@wordpress/block-editor';
import {
  PanelBody,
  Button,
  SearchControl,
  Spinner,
  Notice,
  Modal,
  CheckboxControl,
  ToggleControl
} from '@wordpress/components';
import { useState, useEffect, useMemo } from '@wordpress/element';
import { closeSmall, edit, chevronUp, chevronDown } from '@wordpress/icons';
import apiFetch from '@wordpress/api-fetch';
import { decodeEntities } from '@wordpress/html-entities';

const Edit = ({ attributes, setAttributes }) => {
  const { selectedServices, title } = attributes;
  const [allServices, setAllServices] = useState([]);
  const [isLoading, setIsLoading] = useState(true);
  const [error, setError] = useState(null);
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [modalSearch, setModalSearch] = useState('');
  const [tempSelection, setTempSelection] = useState([]);
  const [showOnlyAvailable, setShowOnlyAvailable] = useState(true);

  // Загрузка всех услуг
  useEffect(() => {
    setIsLoading(true);
    setError(null);

    apiFetch({
      path: '/wp/v2/services?per_page=100&_fields=id,title,status,link&orderby=title&order=asc'
    })
      .then(services => {
        setAllServices(services);
        setIsLoading(false);
      })
      .catch(error => {
        console.error('Ошибка загрузки услуг:', error);
        setError(__('Не удалось загрузить услуги. Проверьте REST API.', 'my-plugin'));
        setIsLoading(false);
      });
  }, []);

  // Открытие модального окна
  const openModal = () => {
    setTempSelection([...selectedServices.map(s => s.id)]);
    setIsModalOpen(true);
    setModalSearch('');
  };

  // Фильтрация услуг в модальном окне
  const filteredServices = useMemo(() => {
    let filtered = allServices;

    // Только опубликованные
    if (showOnlyAvailable) {
      filtered = filtered.filter(service => service.status === 'publish');
    }

    // Фильтр по поиску
    if (modalSearch) {
      const term = modalSearch.toLowerCase();
      filtered = filtered.filter(service => {
        const title = decodeEntities(service.title.rendered || service.title).toLowerCase();
        return title.includes(term);
      });
    }

    return filtered;
  }, [allServices, modalSearch, showOnlyAvailable]);

  // Переключение выбора услуги
  const toggleServiceSelection = (serviceId, checked) => {
    setTempSelection(prev => 
      checked 
        ? [...prev, serviceId]
        : prev.filter(id => id !== serviceId)
    );
  };

  // Сохранение выбора из модального окна
  const saveSelection = () => {
    const selected = allServices
      .filter(service => tempSelection.includes(service.id))
      .map(service => ({
        id: service.id,
        title: decodeEntities(service.title.rendered || service.title),
        link: service.link,
        status: service.status
      }));
    
    setAttributes({ 
      selectedServices: selected,
      servicesCount: selected.length 
    });
    setIsModalOpen(false);
  };

  // Удаление услуги
  const removeService = (serviceId) => {
    const newSelection = selectedServices.filter(s => s.id !== serviceId);
    setAttributes({ 
      selectedServices: newSelection,
      servicesCount: newSelection.length 
    });
  };

  // Перемещение услуги в списке
  const moveService = (fromIndex, toIndex) => {
    const newSelection = [...selectedServices];
    const [movedItem] = newSelection.splice(fromIndex, 1);
    newSelection.splice(toIndex, 0, movedItem);
    setAttributes({ selectedServices: newSelection });
  };

  // Очистка всех выбранных
  const clearAll = () => {
    setAttributes({ 
      selectedServices: [],
      servicesCount: 0 
    });
  };

  // Выбрать все отфильтрованные услуги
  const selectAllFiltered = () => {
    const filteredIds = filteredServices.map(service => service.id);
    const newSelection = [...new Set([...tempSelection, ...filteredIds])];
    setTempSelection(newSelection);
  };

  // Снять выбор со всех отфильтрованных
  const deselectAllFiltered = () => {
    const filteredIds = filteredServices.map(service => service.id);
    const newSelection = tempSelection.filter(id => !filteredIds.includes(id));
    setTempSelection(newSelection);
  };

  const blockProps = useBlockProps({
    className: 'services-picker-block'
  });

  if (isLoading) {
    return (
      <div {...blockProps}>
        <div className="services-picker-loading">
          <Spinner />
          <p>{__('Загрузка услуг...', 'my-plugin')}</p>
        </div>
      </div>
    );
  }

  if (error) {
    return (
      <div {...blockProps}>
        <Notice status="error" isDismissible={false}>
          {error}
        </Notice>
      </div>
    );
  }

  return (
    <div {...blockProps}>
        <RichText
        tagName="h2"
        className="services-title"
        value={title}
        onChange={(value) => setAttributes({ title: value })}
        placeholder={__('Введите заголовок галереи...', 'my-theme')}
        allowedFormats={['core/bold', 'core/italic', 'core/link']}
        />
      <InspectorControls>
        <PanelBody title={__('Настройки услуг', 'my-plugin')} initialOpen={true}>
          <div className="services-stats">
            <p>
              <strong>{__('Всего услуг:', 'my-plugin')}</strong> {allServices.length}<br />
              <strong>{__('Опубликовано:', 'my-plugin')}</strong> {allServices.filter(s => s.status === 'publish').length}<br />
              <strong>{__('Выбрано:', 'my-plugin')}</strong> {selectedServices.length}
            </p>
          </div>
          
          {selectedServices.length > 0 && (
            <Button
              variant="secondary"
              onClick={clearAll}
              style={{ marginTop: '10px', width: '100%' }}
            >
              {__('Очистить все выбранные', 'my-plugin')}
            </Button>
          )}
        </PanelBody>
      </InspectorControls>

      <div className="services-picker-editor">
        <div className="services-header">
          <h3>{__('Выбор услуг', 'my-plugin')}</h3>
          <Button
            variant="primary"
            onClick={openModal}
            icon={edit}
            className="open-modal-btn"
          >
            {__('Выбрать услуги', 'my-plugin')}
          </Button>
        </div>

        {selectedServices.length > 0 ? (
          <div className="selected-services-list">
            <div className="selected-header">
              <p><strong>{__('Выбранные услуги:', 'my-plugin')} ({selectedServices.length})</strong></p>
              <Button
                variant="link"
                onClick={openModal}
                className="edit-selection-btn"
              >
                {__('Изменить', 'my-plugin')}
              </Button>
            </div>
            
            <div className="services-list-compact">
              {selectedServices.map((service, index) => (
                <div key={service.id} className="selected-service-compact">
                  <div className="service-compact-content">
                    <div className="service-index">{index + 1}</div>
                    <div className="service-info-compact">
                      <div className="service-title-compact">
                        {service.title}
                      </div>
                      <div className="service-meta-compact">
                        ID: {service.id}
                        {service.status !== 'publish' && (
                          <span className="status-badge-compact"> ({__('черновик', 'my-plugin')})</span>
                        )}
                      </div>
                    </div>
                    <div className="service-actions-compact">
                      {index > 0 && (
                        <Button
                          icon={chevronUp}
                          label={__('Поднять', 'my-plugin')}
                          onClick={() => moveService(index, index - 1)}
                          size="small"
                          className="move-btn"
                        />
                      )}
                      {index < selectedServices.length - 1 && (
                        <Button
                          icon={chevronDown}
                          label={__('Опустить', 'my-plugin')}
                          onClick={() => moveService(index, index + 1)}
                          size="small"
                          className="move-btn"
                        />
                      )}
                      <Button
                        icon={closeSmall}
                        label={__('Удалить', 'my-plugin')}
                        onClick={() => removeService(service.id)}
                        isDestructive
                        size="small"
                        className="remove-btn"
                      />
                    </div>
                  </div>
                </div>
              ))}
            </div>
            
            <div className="preview-notice">
              <span className="dashicons dashicons-info"></span>
              {__('Порядок услуг здесь соответствует порядку отображения на сайте.', 'my-plugin')}
            </div>
          </div>
        ) : (
          <div className="empty-state-compact">
            <div className="empty-icon">📋</div>
            <p>{__('Услуги не выбраны. Нажмите кнопку "Выбрать услуги" для добавления.', 'my-plugin')}</p>
            <Button
              variant="primary"
              onClick={openModal}
              style={{ marginTop: '15px' }}
            >
              {__('Выбрать услуги', 'my-plugin')}
            </Button>
          </div>
        )}

        {/* Модальное окно выбора */}
        {isModalOpen && (
          <Modal
            title={__('Выбор услуг', 'my-plugin')}
            onRequestClose={() => setIsModalOpen(false)}
            className="services-modal"
            isFullScreen={false}
            overlayClassName="services-modal-overlay"
          >
            <div className="modal-header">
              <div className="modal-stats">
                <span className="stat-item">
                  {__('Всего:', 'my-plugin')} <strong>{allServices.length}</strong>
                </span>
                <span className="stat-item">
                  {__('Выбрано:', 'my-plugin')} <strong>{tempSelection.length}</strong>
                </span>
              </div>
              
              <div className="modal-controls">
                <ToggleControl
                  label={__('Только опубликованные', 'my-plugin')}
                  checked={showOnlyAvailable}
                  onChange={setShowOnlyAvailable}
                  className="published-toggle"
                />
                
                <SearchControl
                  value={modalSearch}
                  onChange={setModalSearch}
                  placeholder={__('Поиск услуг...', 'my-plugin')}
                  className="modal-search"
                />
              </div>
            </div>

            <div className="modal-actions-top">
              <Button
                variant="secondary"
                size="small"
                onClick={selectAllFiltered}
                className="select-all-btn"
              >
                {__('Выбрать все', 'my-plugin')}
              </Button>
              <Button
                variant="secondary"
                size="small"
                onClick={deselectAllFiltered}
                className="deselect-all-btn"
              >
                {__('Снять все', 'my-plugin')}
              </Button>
            </div>

            <div className="modal-services-list">
              {filteredServices.length === 0 ? (
                <Notice status="warning" isDismissible={false}>
                  {modalSearch 
                    ? __('Услуги по вашему запросу не найдены.', 'my-plugin')
                    : __('Нет услуг для отображения.', 'my-plugin')
                  }
                </Notice>
              ) : (
                <div className="services-checkbox-list">
                  {filteredServices.map(service => {
                    const isPublished = service.status === 'publish';
                    const isSelected = tempSelection.includes(service.id);
                    
                    return (
                      <div 
                        key={service.id} 
                        className={`service-checkbox-item ${isSelected ? 'selected' : ''} ${!isPublished ? 'draft' : ''}`}
                      >
                        <CheckboxControl
                          label={
                            <div className="service-label">
                              <span className="service-title-text">
                                {decodeEntities(service.title.rendered || service.title)}
                              </span>
                              {!isPublished && (
                                <span className="service-status">({__('черновик', 'my-plugin')})</span>
                              )}
                              <span className="service-id">ID: {service.id}</span>
                            </div>
                          }
                          checked={isSelected}
                          onChange={(checked) => toggleServiceSelection(service.id, checked)}
                          disabled={!isPublished}
                        />
                      </div>
                    );
                  })}
                </div>
              )}
            </div>

            <div className="modal-footer">
              <div className="footer-stats">
                {__('Выбрано услуг:', 'my-plugin')} <strong>{tempSelection.length}</strong>
              </div>
              
              <div className="footer-actions">
                <Button
                  variant="tertiary"
                  onClick={() => setIsModalOpen(false)}
                  className="cancel-btn"
                >
                  {__('Отмена', 'my-plugin')}
                </Button>
                
                <Button
                  variant="primary"
                  onClick={saveSelection}
                  className="save-btn"
                >
                  {__('Применить выбор', 'my-plugin')}
                </Button>
              </div>
            </div>
          </Modal>
        )}
      </div>
    </div>
  );
};

export default Edit;