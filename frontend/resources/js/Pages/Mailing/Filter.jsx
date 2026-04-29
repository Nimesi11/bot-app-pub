import styled from "styled-components";

const Select = styled.select.attrs({as: 'select'})``

export function Filter({filters, setFilterSearch, setFilterBot, setFilterTag}) {

    return (
        <div className="m-3">
            <div className="row">
                <input
                    className="form-control"
                    id="myInput"
                    type="text"
                    placeholder="Поиск.."
                    onChange={(e) => setFilterSearch(e.target.value)} // Обработчик события
                />
            </div>
            <br></br>
            <div className="row">
                <div className="col">
                    <label className="form-label" htmlFor="inputToken">Бот:</label>
                    <Select className={'form-control'}
                            onChange={(e) => setFilterBot(parseInt(e.target.value, 10))}
                            required={true}>
                        <option key={'-1'} value={-1}></option>
                        {
                            filters.bots.map((bot, index) => {
                                return <option key={bot.id} value={bot.id}>{bot.name}</option>
                            })
                        }
                    </Select>
                </div>
                <div className="col">
                    <label className="form-label" htmlFor="inputToken">Рассылка по тегу:</label>
                    <Select className={'form-control'}
                            onChange={(e) => setFilterTag(parseInt(e.target.value, 10))}
                            required={true}>
                        <option key={'-1'} value={-1}></option>
                        {
                            filters.tags.map((tag, index) => {
                                return <option key={tag.id} value={tag.id}>{tag.name}</option>
                            })
                        }
                    </Select>
                </div>
            </div>
        </div>
    );
}