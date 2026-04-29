import React from 'react';
import { Edit, Trash2, ToggleLeft, ToggleRight } from 'lucide-react';

const ProductsTable = ({
                           filteredProducts,
                           onEdit,
                           onDelete,
                           onToggleActive,
                           currencies,
                           channels,
                           paymentProviders
                       }) => {
    // Helper function to find currency name by id
    const getCurrencyName = (currencyId) => {
        const currency = currencies.find(c => c.id === currencyId);
        return currency ? currency.name : currencyId;
    };

    // Helper function to find channel name by id
    const getChannelName = (channelId) => {
        const channel = channels.find(c => c.tgId === channelId);
        return channel ? channel.name : channelId;
    };

    return (
        <div style={{
            overflowX: 'auto',
            border: '1px solid #e2e8f0',
            borderRadius: '0.5rem'
        }}>
            <table style={{
                width: '100%',
                textAlign: 'left',
                borderCollapse: 'collapse'
            }}>
                <thead style={{
                    backgroundColor: '#f8fafc',
                    borderBottom: '2px solid #e2e8f0'
                }}>
                <tr>
                    <th style={{
                        padding: '0.75rem 1rem',
                        fontSize: '0.875rem',
                        fontWeight: '500',
                        borderBottom: '1px solid #e2e8f0',
                        borderRight: '1px solid #e2e8f0'
                    }}>Название</th>
                    <th style={{
                        padding: '0.75rem 1rem',
                        fontSize: '0.875rem',
                        fontWeight: '500',
                        borderBottom: '1px solid #e2e8f0',
                        borderRight: '1px solid #e2e8f0'
                    }}>Тип</th>
                    <th style={{
                        padding: '0.75rem 1rem',
                        fontSize: '0.875rem',
                        fontWeight: '500',
                        borderBottom: '1px solid #e2e8f0',
                        borderRight: '1px solid #e2e8f0'
                    }}>Telegram-канал</th>
                    <th style={{
                        padding: '0.75rem 1rem',
                        fontSize: '0.875rem',
                        fontWeight: '500',
                        borderBottom: '1px solid #e2e8f0',
                        borderRight: '1px solid #e2e8f0'
                    }}>Тип подписки</th>
                    <th style={{
                        padding: '0.75rem 1rem',
                        fontSize: '0.875rem',
                        fontWeight: '500',
                        borderBottom: '1px solid #e2e8f0',
                        borderRight: '1px solid #e2e8f0'
                    }}>Валюта</th>
                    <th style={{
                        padding: '0.75rem 1rem',
                        fontSize: '0.875rem',
                        fontWeight: '500',
                        borderBottom: '1px solid #e2e8f0',
                        borderRight: '1px solid #e2e8f0'
                    }}>Цена</th>
                    <th style={{
                        padding: '0.75rem 1rem',
                        fontSize: '0.875rem',
                        fontWeight: '500',
                        borderBottom: '1px solid #e2e8f0',
                        borderRight: '1px solid #e2e8f0'
                    }}>Статус</th>
                    <th style={{
                        padding: '0.75rem 1rem',
                        fontSize: '0.875rem',
                        fontWeight: '500',
                        borderBottom: '1px solid #e2e8f0',
                        borderRight: '1px solid #e2e8f0'
                    }}>Способ оплаты</th>
                    <th style={{
                        padding: '0.75rem 1rem',
                        fontSize: '0.875rem',
                        fontWeight: '500',
                        borderBottom: '1px solid #e2e8f0',
                        borderRight: '1px solid #e2e8f0'
                    }}>Бот</th>
                    <th style={{
                        padding: '0.75rem 1rem',
                        fontSize: '0.875rem',
                        fontWeight: '500',
                        borderBottom: '1px solid #e2e8f0',
                        borderRight: '1px solid #e2e8f0'
                    }}>Создан</th>
                    <th style={{
                        padding: '0.75rem 1rem',
                        fontSize: '0.875rem',
                        fontWeight: '500',
                        borderBottom: '1px solid #e2e8f0'
                    }}>Действия</th>
                </tr>
                </thead>
                <tbody>
                {filteredProducts.length === 0 ? (
                    <tr>
                        <td colSpan={11} style={{
                            textAlign: 'center',
                            padding: '2rem 1rem',
                            color: '#64748b',
                            borderBottom: '1px solid #e2e8f0'
                        }}>
                            Нет продуктов, соответствующих критериям поиска
                        </td>
                    </tr>
                ) : (
                    filteredProducts.map((product) => (
                        <tr key={product.id} style={{
                            borderBottom: '1px solid #e2e8f0',
                            backgroundColor: 'white',
                            transition: 'background-color 0.2s'
                        }}
                            onMouseEnter={(e) => e.currentTarget.style.backgroundColor = '#f8fafc'}
                            onMouseLeave={(e) => e.currentTarget.style.backgroundColor = 'white'}
                        >
                            <td style={{
                                padding: '0.75rem 1rem',
                                fontSize: '0.875rem',
                                fontWeight: '500',
                                borderRight: '1px solid #e2e8f0'
                            }}>{product.name}</td>
                            <td style={{
                                padding: '0.75rem 1rem',
                                fontSize: '0.875rem',
                                borderRight: '1px solid #e2e8f0'
                            }}>
                  <span style={{
                      display: 'inline-flex',
                      alignItems: 'center',
                      padding: '0.125rem 0.5rem',
                      borderRadius: '0.25rem',
                      border: '1px solid #e2e8f0',
                      fontSize: '0.75rem',
                      backgroundColor: 'white'
                  }}>{product.type}</span>
                            </td>
                            <td style={{
                                padding: '0.75rem 1rem',
                                fontSize: '0.875rem',
                                borderRight: '1px solid #e2e8f0'
                            }}>
                                <a
                                    href={product.telegramChannelLink ? `${product.telegramChannelLink}` : "#"}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    style={{
                                        color: '#3b82f6',
                                        textDecoration: 'none'
                                    }}
                                >
                                    {getChannelName(product.channelId)}
                                </a>
                            </td>
                            <td style={{
                                padding: '0.75rem 1rem',
                                fontSize: '0.875rem',
                                borderRight: '1px solid #e2e8f0'
                            }}>{product.subscriptionType}</td>
                            <td style={{
                                padding: '0.75rem 1rem',
                                fontSize: '0.875rem',
                                borderRight: '1px solid #e2e8f0'
                            }}>{getCurrencyName(product.currencyId)}</td>
                            <td style={{
                                padding: '0.75rem 1rem',
                                fontSize: '0.875rem',
                                borderRight: '1px solid #e2e8f0'
                            }}>{product.price}</td>
                            <td style={{
                                padding: '0.75rem 1rem',
                                fontSize: '0.875rem',
                                borderRight: '1px solid #e2e8f0'
                            }}>
                  <span style={{
                      display: 'inline-flex',
                      alignItems: 'center',
                      padding: '0.125rem 0.5rem',
                      borderRadius: '0.25rem',
                      fontSize: '0.75rem',
                      backgroundColor: product.active ? 'rgba(34, 197, 94, 0.2)' : 'rgba(100, 116, 139, 0.2)',
                      color: product.active ? 'rgb(22, 163, 74)' : 'rgb(71, 85, 105)'
                  }}>
                    {product.active ? 'Активен' : 'Неактивен'}
                  </span>
                            </td>
                            <td style={{
                                padding: '0.75rem 1rem',
                                fontSize: '0.875rem',
                                borderRight: '1px solid #e2e8f0'
                            }}>
                  <span style={{
                      display: 'inline-flex',
                      alignItems: 'center',
                      padding: '0.125rem 0.5rem',
                      borderRadius: '0.25rem',
                      border: '1px solid #e2e8f0',
                      fontSize: '0.75rem',
                      backgroundColor: 'white'
                  }}>
                    {product.paymentProviderId ?
                        (paymentProviders.find(p => p.id === product.paymentProviderId)?.name || product.paymentProviderId) :
                        'Не указано'
                    }
                  </span>
                            </td>
                            <td style={{
                                padding: '0.75rem 1rem',
                                fontSize: '0.875rem',
                                borderRight: '1px solid #e2e8f0'
                            }}>
                                <a
                                    href={product.botLink ? `${product.botLink}` : "#"}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    style={{
                                        color: '#3b82f6',
                                        textDecoration: 'none'
                                    }}
                                >
                                    {product.botId ?
                                        (channels.find(b => b.botId === product.botId)?.name || `Бот ${product.botId}`) :
                                        'Не указано'
                                    }
                                </a>
                            </td>
                            <td style={{
                                padding: '0.75rem 1rem',
                                fontSize: '0.875rem',
                                borderRight: '1px solid #e2e8f0'
                            }}>{product.createdAt}</td>
                            <td style={{
                                padding: '0.75rem 1rem',
                                fontSize: '0.875rem'
                            }}>
                                <div style={{
                                    display: 'flex',
                                    alignItems: 'center',
                                    gap: '0.5rem'
                                }}>
                                    <button
                                        onClick={() => onEdit(product)}
                                        style={{
                                            display: 'inline-flex',
                                            alignItems: 'center',
                                            justifyContent: 'center',
                                            height: '2rem',
                                            width: '2rem',
                                            padding: '0',
                                            backgroundColor: 'transparent',
                                            color: '#64748b',
                                            border: 'none',
                                            borderRadius: '0.375rem',
                                            cursor: 'pointer'
                                        }}
                                        onMouseEnter={(e) => {
                                            e.currentTarget.style.backgroundColor = '#f1f5f9';
                                            e.currentTarget.style.color = '#0f172a';
                                        }}
                                        onMouseLeave={(e) => {
                                            e.currentTarget.style.backgroundColor = 'transparent';
                                            e.currentTarget.style.color = '#64748b';
                                        }}
                                    >
                                        <Edit size={16} />
                                    </button>
                                    <button
                                        onClick={() => onDelete(product.id)}
                                        style={{
                                            display: 'inline-flex',
                                            alignItems: 'center',
                                            justifyContent: 'center',
                                            height: '2rem',
                                            width: '2rem',
                                            padding: '0',
                                            backgroundColor: 'transparent',
                                            color: '#64748b',
                                            border: 'none',
                                            borderRadius: '0.375rem',
                                            cursor: 'pointer'
                                        }}
                                        onMouseEnter={(e) => {
                                            e.currentTarget.style.backgroundColor = '#f1f5f9';
                                            e.currentTarget.style.color = '#0f172a';
                                        }}
                                        onMouseLeave={(e) => {
                                            e.currentTarget.style.backgroundColor = 'transparent';
                                            e.currentTarget.style.color = '#64748b';
                                        }}
                                    >
                                        <Trash2 size={16} />
                                    </button>
                                    <button
                                        onClick={() => onToggleActive(product.id)}
                                        style={{
                                            display: 'inline-flex',
                                            alignItems: 'center',
                                            justifyContent: 'center',
                                            height: '2rem',
                                            width: '2rem',
                                            padding: '0',
                                            backgroundColor: 'transparent',
                                            color: '#64748b',
                                            border: 'none',
                                            borderRadius: '0.375rem',
                                            cursor: 'pointer'
                                        }}
                                        onMouseEnter={(e) => {
                                            e.currentTarget.style.backgroundColor = '#f1f5f9';
                                            e.currentTarget.style.color = '#0f172a';
                                        }}
                                        onMouseLeave={(e) => {
                                            e.currentTarget.style.backgroundColor = 'transparent';
                                            e.currentTarget.style.color = '#64748b';
                                        }}
                                    >
                                        {product.active ? <ToggleRight size={16} /> : <ToggleLeft size={16} />}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    ))
                )}
                </tbody>
            </table>
        </div>
    );
};

export default ProductsTable;
