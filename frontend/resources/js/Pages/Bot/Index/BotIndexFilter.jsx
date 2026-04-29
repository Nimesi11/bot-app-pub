import styled from "styled-components";

const Select = styled.select.attrs({as: 'select'})``

export function BotIndexFilter({ projects, setFilterSearch, setFilterProject }) {
    return (
        <div className="m-3">
            <div className="row">
                <div className="col">
                    <input
                        className="form-control"
                        id="myInput"
                        type="text"
                        placeholder="Поиск.."
                        onChange={(e) => setFilterSearch(e.target.value)} // Обработчик события
                    />
                    <br></br>
                </div>
            </div>
            <div className="row">

                <div className="col">
                    <label className="form-label" htmlFor="inputToken">Проект</label>
                    <Select className={'form-control'}
                            onChange={(e) => {
                                setFilterProject(parseInt(e.target.value, 10))
                            }}
                            required={true}>
                        <option key={'-1'} value={-1}></option>
                        {
                            projects.map((project, index) => {
                                return <option key={project.id} value={project.id}>{project.name}</option>
                            })
                        }
                    </Select>
                </div>
            </div>
        </div>
    );
}