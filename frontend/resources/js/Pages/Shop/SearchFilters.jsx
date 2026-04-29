import React from 'react';
import { Search, Filter } from 'lucide-react';

const SearchFilters = ({
                         searchTerm,
                         setSearchTerm,
                         filters,
                         setFilters,
                         showFilters,
                         setShowFilters,
                         productTypes,
                         channels,
                         resetFilters
                       }) => {
  return (
      <div style={{
        backgroundColor: '#f1f5f9',
        padding: '1rem',
        borderBottom: '1px solid #e2e8f0'
      }}>
        <div style={{
          display: 'flex',
          flexDirection: 'column',
          gap: '1rem'
        }}>
          <div style={{
            display: 'flex',
            flexWrap: 'wrap',
            gap: '1rem',
            alignItems: 'center',
            justifyContent: 'space-between'
          }}>
            <div style={{
              position: 'relative',
              width: '100%',
              maxWidth: '28rem'
            }}>
              <div style={{
                position: 'absolute',
                left: '0.75rem',
                top: '0.625rem',
                color: '#64748b'
              }}>
                <Search size={16} />
              </div>
              <input
                  type="text"
                  placeholder="Поиск по названию, каналу или боту..."
                  value={searchTerm}
                  onChange={(e) => setSearchTerm(e.target.value)}
                  style={{
                    width: '100%',
                    height: '2.5rem',
                    paddingLeft: '2.5rem',
                    paddingRight: '0.75rem',
                    borderRadius: '0.375rem',
                    border: '1px solid #cbd5e1',
                    backgroundColor: 'white'
                  }}
              />
            </div>
            <button
                onClick={() => setShowFilters(!showFilters)}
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
              <Filter size={16} />
              <span>Фильтры</span>
              {(filters.type || filters.active || filters.channel) && (
                  <span style={{
                    display: 'inline-flex',
                    alignItems: 'center',
                    justifyContent: 'center',
                    borderRadius: '9999px',
                    padding: '0 0.5rem',
                    height: '1.25rem',
                    fontSize: '0.75rem',
                    fontWeight: '500',
                    marginLeft: '0.25rem',
                    backgroundColor: '#e2e8f0',
                    color: '#475569'
                  }}>
                {[filters.type, filters.active, filters.channel].filter(Boolean).length}
              </span>
              )}
            </button>
          </div>

          {showFilters && (
              <div style={{
                marginTop: '1rem',
                display: 'grid',
                gridTemplateColumns: 'repeat(auto-fill, minmax(250px, 1fr))',
                gap: '1rem'
              }}>
                <div style={{
                  display: 'flex',
                  flexDirection: 'column',
                  gap: '0.5rem'
                }}>
                  <label
                      htmlFor="typeFilter"
                      style={{
                        fontSize: '0.875rem',
                        fontWeight: '500'
                      }}
                  >
                    Тип продукта
                  </label>
                  <select
                      id="typeFilter"
                      value={filters.type}
                      onChange={(e) => setFilters({...filters, type: e.target.value})}
                      style={{
                        width: '100%',
                        height: '2.5rem',
                        padding: '0 0.75rem',
                        borderRadius: '0.375rem',
                        border: '1px solid #cbd5e1',
                        backgroundColor: 'white'
                      }}
                  >
                    <option value="">Все типы</option>
                    {productTypes.map((type, index) => (
                        <option key={index} value={type}>{type}</option>
                    ))}
                  </select>
                </div>

                <div style={{
                  display: 'flex',
                  flexDirection: 'column',
                  gap: '0.5rem'
                }}>
                  <label
                      htmlFor="activeFilter"
                      style={{
                        fontSize: '0.875rem',
                        fontWeight: '500'
                      }}
                  >
                    Статус
                  </label>
                  <select
                      id="activeFilter"
                      value={filters.active}
                      onChange={(e) => setFilters({...filters, active: e.target.value})}
                      style={{
                        width: '100%',
                        height: '2.5rem',
                        padding: '0 0.75rem',
                        borderRadius: '0.375rem',
                        border: '1px solid #cbd5e1',
                        backgroundColor: 'white'
                      }}
                  >
                    <option value="">Любой статус</option>
                    <option value="active">Активные</option>
                    <option value="inactive">Неактивные</option>
                  </select>
                </div>

                <div style={{
                  display: 'flex',
                  flexDirection: 'column',
                  gap: '0.5rem'
                }}>
                  <label
                      htmlFor="channelFilter"
                      style={{
                        fontSize: '0.875rem',
                        fontWeight: '500'
                      }}
                  >
                    Telegram-канал
                  </label>
                  <select
                      id="channelFilter"
                      value={filters.channel}
                      onChange={(e) => setFilters({...filters, channel: e.target.value})}
                      style={{
                        width: '100%',
                        height: '2.5rem',
                        padding: '0 0.75rem',
                        borderRadius: '0.375rem',
                        border: '1px solid #cbd5e1',
                        backgroundColor: 'white'
                      }}
                  >
                    <option value="">Все каналы</option>
                    {channels.map((channel) => (
                        <option key={channel.id} value={channel.id}>{channel.name}</option>
                    ))}
                  </select>
                </div>

                <div style={{
                  display: 'flex',
                  alignItems: 'flex-end'
                }}>
                  <button
                      onClick={resetFilters}
                      style={{
                        padding: '0.625rem 1rem',
                        borderRadius: '0.375rem',
                        fontSize: '0.875rem',
                        fontWeight: '500',
                        border: '1px solid #cbd5e1',
                        backgroundColor: 'transparent',
                        cursor: 'pointer'
                      }}
                  >
                    Сбросить фильтры
                  </button>
                </div>
              </div>
          )}
        </div>
      </div>
  );
};

export default SearchFilters;