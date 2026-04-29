import React, { useState, useEffect } from 'react';
import { X } from 'lucide-react';

const ProductModal = ({
                          isOpen,
                          onClose,
                          onSubmit,
                          editingProduct,
                          bots,
                          channels,
                          productTypes,
                          billTypes,
                          currencies,
                          paymentProviders
                      }) => {
    const [formValues, setFormValues] = useState({
        name: '',
        type: productTypes[0] || '',
        botId: '',
        channelId: '',
        telegramChannelLink: '',
        subscriptionType: billTypes[0] || '',
        price: '',
        currencyId: currencies.length > 0 ? currencies[0].id : '',
        paymentProviderId: paymentProviders.length > 0 ? paymentProviders[0].id : '',
        active: true,
    });

    const [formErrors, setFormErrors] = useState({
        name: false,
        botId: false,
        channelId: false,
        price: false,
        telegramChannelLink: false,
    });

    const [availableChannels, setAvailableChannels] = useState([]);

    // Update form values when editing product
    useEffect(() => {
        if (editingProduct) {
            setFormValues({
                name: editingProduct.name || '',
                type: editingProduct.type || productTypes[0] || '',
                botId: editingProduct.botId || '',
                channelId: editingProduct.channelId || '',
                telegramChannelLink: editingProduct.telegramChannelLink || '',
                subscriptionType: editingProduct.subscriptionType || billTypes[0] || '',
                price: String(editingProduct.price) || '',
                currencyId: editingProduct.currencyId || (currencies.length > 0 ? currencies[0].id : ''),
                paymentProviderId: editingProduct.paymentProviderId || (paymentProviders.length > 0 ? paymentProviders[0].id : ''),
                active: editingProduct.active !== undefined ? editingProduct.active : true,
            });

            // Update available channels based on selected bot
            if (editingProduct.botId) {
                updateAvailableChannels(editingProduct.botId);
            }
        } else {
            setFormValues({
                name: '',
                type: productTypes[0] || '',
                botId: '',
                channelId: '',
                telegramChannelLink: '',
                subscriptionType: billTypes[0] || '',
                price: '',
                currencyId: currencies.length > 0 ? currencies[0].id : '',
                paymentProviderId: paymentProviders.length > 0 ? paymentProviders[0].id : '',
                active: true,
            });
            setAvailableChannels([]);
        }
    }, [editingProduct, productTypes, billTypes, currencies, paymentProviders]);

    const updateAvailableChannels = (botId) => {
        const filteredChannels = channels.filter(channel => String(channel.botId) === String(botId));
        setAvailableChannels(filteredChannels);

        // Reset channel selection if current selection is not valid for the new bot
        if (formValues.channelId && !filteredChannels.some(c => String(c.id) === String(formValues.channelId))) {
            setFormValues(prev => ({
                ...prev,
                channelId: filteredChannels.length > 0 ? filteredChannels[0].id : ''
            }));
        }
    };

    const handleInputChange = (e) => {
        const { name, value } = e.target;

        if (name === 'botId') {
            updateAvailableChannels(value);
        }

        setFormValues({
            ...formValues,
            [name]: value,
        });

        // Clear error if field is filled
        if (value && formErrors[name]) {
            setFormErrors({
                ...formErrors,
                [name]: false,
            });
        }
    };

    const handleToggleSwitch = () => {
        setFormValues({
            ...formValues,
            active: !formValues.active,
        });
    };

    const validateForm = () => {
        const errors = {
            name: !formValues.name,
            botId: !formValues.botId,
            channelId: !formValues.channelId,
            price: !formValues.price,
            telegramChannelLink: !formValues.telegramChannelLink,
        };

        setFormErrors(errors);
        return !Object.values(errors).some(Boolean);
    };

    const handleSubmit = () => {
        if (!validateForm()) {
            return;
        }

        onSubmit({
            ...formValues,
            price: parseFloat(formValues.price)
        });
    };

    if (!isOpen) return null;

    return (
        <div style={{
            position: 'fixed',
            top: 0,
            left: 0,
            right: 0,
            bottom: 0,
            backgroundColor: 'rgba(0, 0, 0, 0.5)',
            display: 'flex',
            alignItems: 'center',
            justifyContent: 'center',
            zIndex: 50
        }} onClick={onClose}>
            <div
                style={{
                    backgroundColor: 'white',
                    borderRadius: '0.5rem',
                    border: '1px solid #e2e8f0',
                    boxShadow: '0 10px 15px -3px rgba(0, 0, 0, 0.1)',
                    width: '100%',
                    maxWidth: '600px',
                    maxHeight: '90vh',
                    overflowY: 'auto'
                }}
                onClick={(e) => e.stopPropagation()}
            >
                <div style={{
                    padding: '1.5rem 1.5rem 0.5rem 1.5rem',
                    borderBottom: '1px solid #e2e8f0',
                    backgroundColor: 'white'
                }}>
                    <h3 style={{
                        fontSize: '1.25rem',
                        fontWeight: '600',
                        marginBottom: '0.5rem'
                    }}>
                        {editingProduct ? 'Редактировать продукт' : 'Создать новый продукт'}
                    </h3>
                    <p style={{
                        fontSize: '0.875rem',
                        color: '#64748b'
                    }}>
                        Заполните форму для {editingProduct ? 'обновления существующего' : 'создания нового'} продукта
                    </p>
                </div>

                <div style={{
                    padding: '1rem 1.5rem',
                    backgroundColor: 'white'
                }}>
                    <div style={{
                        display: 'flex',
                        flexDirection: 'column',
                        gap: '1rem'
                    }}>
                        <div style={{
                            display: 'flex',
                            flexDirection: 'column',
                            gap: '0.5rem',
                            marginBottom: '1rem'
                        }}>
                            <label
                                htmlFor="botId"
                                style={{
                                    fontSize: '0.875rem',
                                    fontWeight: '500'
                                }}
                            >
                                Telegram-бот <span style={{color: '#ef4444'}}>*</span>
                            </label>
                            <select
                                id="botId"
                                name="botId"
                                value={formValues.botId}
                                onChange={handleInputChange}
                                style={{
                                    width: '100%',
                                    height: '2.5rem',
                                    padding: '0 0.75rem',
                                    borderRadius: '0.375rem',
                                    border: '1px solid #cbd5e1',
                                    backgroundColor: 'white'
                                }}
                            >
                                <option value="">Выберите бота</option>
                                {bots.map((bot) => (
                                    <option key={bot.id} value={bot.id}>{bot.name}</option>
                                ))}
                            </select>
                            {formErrors.botId && (
                                <p style={{color: '#ef4444', fontSize: '0.75rem', marginTop: '0.25rem'}}>
                                    Выберите бота
                                </p>
                            )}
                        </div>

                        <div style={{
                            display: 'flex',
                            flexDirection: 'column',
                            gap: '0.5rem',
                            marginBottom: '1rem'
                        }}>
                            <label
                                htmlFor="channelId"
                                style={{
                                    fontSize: '0.875rem',
                                    fontWeight: '500'
                                }}
                            >
                                Telegram-канал <span style={{color: '#ef4444'}}>*</span>
                            </label>
                            <select
                                id="channelId"
                                name="channelId"
                                value={formValues.channelId}
                                onChange={handleInputChange}
                                disabled={!formValues.botId}
                                style={{
                                    width: '100%',
                                    height: '2.5rem',
                                    padding: '0 0.75rem',
                                    borderRadius: '0.375rem',
                                    border: '1px solid #cbd5e1',
                                    backgroundColor: 'white',
                                    opacity: formValues.botId ? 1 : 0.6,
                                    cursor: formValues.botId ? 'pointer' : 'not-allowed'
                                }}
                            >
                                <option value="">Выберите канал</option>
                                {availableChannels.map((channel) => (
                                    <option key={channel.id} value={channel.id}>{channel.name}</option>
                                ))}
                            </select>
                            {formErrors.channelId && (
                                <p style={{color: '#ef4444', fontSize: '0.75rem', marginTop: '0.25rem'}}>
                                    Выберите канал
                                </p>
                            )}
                            {formValues.botId && availableChannels.length === 0 && (
                                <p style={{color: '#ef4444', fontSize: '0.75rem', marginTop: '0.25rem'}}>
                                    Нет доступных каналов для этого бота
                                </p>
                            )}
                        </div>

                        <div style={{
                            display: 'flex',
                            flexDirection: 'column',
                            gap: '0.5rem',
                            marginBottom: '1rem'
                        }}>
                            <label
                                htmlFor="telegramChannelLink"
                                style={{
                                    fontSize: '0.875rem',
                                    fontWeight: '500'
                                }}
                            >
                                Ссылка на Telegram-канал <span style={{color: '#ef4444'}}>*</span>
                            </label>
                            <input
                                id="telegramChannelLink"
                                name="telegramChannelLink"
                                placeholder="Укажите ссылку на канал"
                                value={formValues.telegramChannelLink}
                                onChange={handleInputChange}
                                style={{
                                    width: '100%',
                                    height: '2.5rem',
                                    padding: '0 0.75rem',
                                    borderRadius: '0.375rem',
                                    border: '1px solid #cbd5e1',
                                    backgroundColor: 'white'
                                }}
                            />
                            {formErrors.telegramChannelLink && (
                                <p style={{color: '#ef4444', fontSize: '0.75rem', marginTop: '0.25rem'}}>
                                    Укажите ссылку на Telegram-канал
                                </p>
                            )}
                        </div>

                        <div style={{
                            display: 'flex',
                            flexDirection: 'column',
                            gap: '0.5rem',
                            marginBottom: '1rem'
                        }}>
                            <label
                                htmlFor="name"
                                style={{
                                    fontSize: '0.875rem',
                                    fontWeight: '500'
                                }}
                            >
                                Название продукта <span style={{color: '#ef4444'}}>*</span>
                            </label>
                            <input
                                id="name"
                                name="name"
                                placeholder="Введите название продукта"
                                value={formValues.name}
                                onChange={handleInputChange}
                                style={{
                                    width: '100%',
                                    height: '2.5rem',
                                    padding: '0 0.75rem',
                                    borderRadius: '0.375rem',
                                    border: '1px solid #cbd5e1',
                                    backgroundColor: 'white'
                                }}
                            />
                            {formErrors.name && (
                                <p style={{color: '#ef4444', fontSize: '0.75rem', marginTop: '0.25rem'}}>
                                    Название обязательно
                                </p>
                            )}
                        </div>

                        <div style={{
                            display: 'grid',
                            gridTemplateColumns: '1fr 1fr',
                            gap: '1rem'
                        }}>
                            <div style={{
                                display: 'flex',
                                flexDirection: 'column',
                                gap: '0.5rem',
                                marginBottom: '1rem'
                            }}>
                                <label
                                    htmlFor="type"
                                    style={{
                                        fontSize: '0.875rem',
                                        fontWeight: '500'
                                    }}
                                >
                                    Тип продукта <span style={{color: '#ef4444'}}>*</span>
                                </label>
                                <select
                                    id="type"
                                    name="type"
                                    value={formValues.type}
                                    onChange={handleInputChange}
                                    style={{
                                        width: '100%',
                                        height: '2.5rem',
                                        padding: '0 0.75rem',
                                        borderRadius: '0.375rem',
                                        border: '1px solid #cbd5e1',
                                        backgroundColor: 'white'
                                    }}
                                >
                                    {productTypes.map((type, index) => (
                                        <option key={index} value={type}>{type}</option>
                                    ))}
                                </select>
                            </div>

                            <div style={{
                                display: 'flex',
                                flexDirection: 'column',
                                gap: '0.5rem',
                                marginBottom: '1rem'
                            }}>
                                <label
                                    style={{
                                        fontSize: '0.875rem',
                                        fontWeight: '500'
                                    }}
                                >
                                    Тип подписки <span style={{color: '#ef4444'}}>*</span>
                                </label>
                                <div style={{
                                    display: 'flex',
                                    flexWrap: 'wrap',
                                    gap: '1rem'
                                }}>
                                    {billTypes.map((type, index) => (
                                        <div
                                            key={index}
                                            style={{
                                                display: 'flex',
                                                alignItems: 'center',
                                                gap: '0.5rem'
                                            }}
                                        >
                                            <input
                                                type="radio"
                                                id={`subscription-${index}`}
                                                name="subscriptionType"
                                                value={type}
                                                checked={formValues.subscriptionType === type}
                                                onChange={handleInputChange}
                                                style={{
                                                    width: '1rem',
                                                    height: '1rem',
                                                    cursor: 'pointer'
                                                }}
                                            />
                                            <label
                                                htmlFor={`subscription-${index}`}
                                                style={{
                                                    fontSize: '0.875rem',
                                                    fontWeight: '500'
                                                }}
                                            >{type}</label>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>

                        <div style={{
                            display: 'grid',
                            gridTemplateColumns: '1fr 1fr',
                            gap: '1rem'
                        }}>
                            <div style={{
                                display: 'flex',
                                flexDirection: 'column',
                                gap: '0.5rem',
                                marginBottom: '1rem'
                            }}>
                                <label
                                    htmlFor="price"
                                    style={{
                                        fontSize: '0.875rem',
                                        fontWeight: '500'
                                    }}
                                >
                                    Цена <span style={{color: '#ef4444'}}>*</span>
                                </label>
                                <input
                                    id="price"
                                    name="price"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    placeholder="Введите цену"
                                    value={formValues.price}
                                    onChange={handleInputChange}
                                    style={{
                                        width: '100%',
                                        height: '2.5rem',
                                        padding: '0 0.75rem',
                                        borderRadius: '0.375rem',
                                        border: '1px solid #cbd5e1',
                                        backgroundColor: 'white'
                                    }}
                                />
                                {formErrors.price && (
                                    <p style={{color: '#ef4444', fontSize: '0.75rem', marginTop: '0.25rem'}}>
                                        Введите цену
                                    </p>
                                )}
                            </div>

                            <div style={{
                                display: 'flex',
                                flexDirection: 'column',
                                gap: '0.5rem',
                                marginBottom: '1rem'
                            }}>
                                <label
                                    htmlFor="currencyId"
                                    style={{
                                        fontSize: '0.875rem',
                                        fontWeight: '500'
                                    }}
                                >
                                    Валюта <span style={{color: '#ef4444'}}>*</span>
                                </label>
                                <select
                                    id="currencyId"
                                    name="currencyId"
                                    value={formValues.currencyId}
                                    onChange={handleInputChange}
                                    style={{
                                        width: '100%',
                                        height: '2.5rem',
                                        padding: '0 0.75rem',
                                        borderRadius: '0.375rem',
                                        border: '1px solid #cbd5e1',
                                        backgroundColor: 'white'
                                    }}
                                >
                                    {currencies.map((currency) => (
                                        <option key={currency.id} value={currency.id}>{currency.name}</option>
                                    ))}
                                </select>
                            </div>
                        </div>

                        <div style={{
                            display: 'flex',
                            flexDirection: 'column',
                            gap: '0.5rem',
                            marginBottom: '1rem'
                        }}>
                            <label
                                htmlFor="paymentProviderId"
                                style={{
                                    fontSize: '0.875rem',
                                    fontWeight: '500'
                                }}
                            >
                                Способ оплаты <span style={{color: '#ef4444'}}>*</span>
                            </label>
                            <select
                                id="paymentProviderId"
                                name="paymentProviderId"
                                value={formValues.paymentProviderId}
                                onChange={handleInputChange}
                                style={{
                                    width: '100%',
                                    height: '2.5rem',
                                    padding: '0 0.75rem',
                                    borderRadius: '0.375rem',
                                    border: '1px solid #cbd5e1',
                                    backgroundColor: 'white'
                                }}
                            >
                                {paymentProviders.map((provider) => (
                                    <option key={provider.id} value={provider.id}>{provider.name}</option>
                                ))}
                            </select>
                        </div>

                        <div style={{
                            display: 'flex',
                            alignItems: 'center',
                            gap: '0.5rem'
                        }}>
                            <div
                                onClick={handleToggleSwitch}
                                style={{
                                    position: 'relative',
                                    display: 'inline-flex',
                                    alignItems: 'center',
                                    width: '2.5rem',
                                    height: '1.25rem',
                                    backgroundColor: formValues.active ? '#3b82f6' : '#e2e8f0',
                                    borderRadius: '9999px',
                                    cursor: 'pointer'
                                }}
                            >
                                <div style={{
                                    position: 'absolute',
                                    left: formValues.active ? 'calc(100% - 1.125rem)' : '0.125rem',
                                    width: '1rem',
                                    height: '1rem',
                                    backgroundColor: 'white',
                                    borderRadius: '50%',
                                    transition: 'left 0.2s'
                                }}/>
                            </div>
                            <label
                                style={{
                                    fontSize: '0.875rem',
                                    fontWeight: '500'
                                }}
                            >
                                Продукт активен
                            </label>
                        </div>
                    </div>
                </div>

                <div style={{
                    display: 'flex',
                    justifyContent: 'flex-end',
                    gap: '0.5rem',
                    padding: '1rem 1.5rem 1.5rem',
                    borderTop: '1px solid #e2e8f0',
                    marginTop: '1rem',
                    backgroundColor: 'white'
                }}>
                    <button
                        onClick={onClose}
                        style={{
                            display: 'inline-flex',
                            alignItems: 'center',
                            justifyContent: 'center',
                            gap: '0.5rem',
                            padding: '0.625rem 1rem',
                            borderRadius: '0.375rem',
                            fontSize: '0.875rem',
                            fontWeight: '500',
                            border: '1px solid #cbd5e1',
                            backgroundColor: 'transparent',
                            cursor: 'pointer'
                        }}
                    >
                        Отмена
                    </button>
                    <button
                        onClick={handleSubmit}
                        style={{
                            display: 'inline-flex',
                            alignItems: 'center',
                            justifyContent: 'center',
                            gap: '0.5rem',
                            padding: '0.625rem 1rem',
                            borderRadius: '0.375rem',
                            fontSize: '0.875rem',
                            fontWeight: '500',
                            backgroundColor: '#3b82f6',
                            color: 'white',
                            border: 'none',
                            cursor: 'pointer'
                        }}
                    >
                        {editingProduct ? 'Сохранить изменения' : 'Создать продукт'}
                    </button>
                </div>
            </div>
        </div>
    );
};

export default ProductModal;